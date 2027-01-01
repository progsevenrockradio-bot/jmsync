<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_indexable_initial_html_with_seo_tags_and_no_zoom_lock(): void
    {
        Page::ensureDefaults();

        foreach (['/', '/servicios', '/portfolio', '/blog', '/contacto'] as $path) {
            $response = $this->get($path);
            $response->assertOk();

            $html = $response->getContent();
            $this->assertStringNotContainsString('maximum-scale=1', $html);
            $this->assertStringContainsString('<meta name="description"', $html);
            $this->assertStringContainsString('<link rel="canonical" href="https://jmsync.es', $html);
            $this->assertStringContainsString('<meta property="og:title"', $html);
            $this->assertStringContainsString('application/ld+json', $html);
            $this->assertStringContainsString('<h1>', $html);
            $this->assertStringContainsString('/contacto', $html);
        }
    }

    public function test_www_host_redirects_301_to_https_non_www_preserving_path(): void
    {
        config(['jmsync.seo.force_canonical_redirect' => true]);
        config(['jmsync.seo.canonical_url' => 'https://jmsync.es']);

        $response = $this->get('https://www.jmsync.es/servicios?origen=test');

        $response->assertStatus(301);
        $response->assertRedirect('https://jmsync.es/servicios?origen=test');
    }

    public function test_sitemap_lists_only_published_indexable_urls_and_excludes_admin_and_drafts(): void
    {
        Page::ensureDefaults();

        Page::create([
            'slug'         => 'borrador-oculto',
            'title'        => 'Borrador Oculto',
            'status'       => 'draft',
            'is_indexable' => true,
        ]);

        Project::create([
            'title'     => 'Proyecto Público',
            'slug'      => 'proyecto-publico',
            'excerpt'   => 'Resumen',
            'published' => true,
        ]);

        $author = User::factory()->create(['type' => 'human']);
        Post::create([
            'title'        => 'Artículo Público',
            'slug'         => 'articulo-publico',
            'excerpt'      => 'Resumen artículo',
            'content'      => 'Contenido del artículo',
            'user_id'      => $author->id,
            'published'    => true,
            'published_at' => now()->subMinute(),
        ]);

        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = $response->getContent();
        $this->assertStringContainsString('https://jmsync.es/', $xml);
        $this->assertStringContainsString('https://jmsync.es/servicios', $xml);
        $this->assertStringContainsString('https://jmsync.es/portfolio/proyecto-publico', $xml);
        $this->assertStringContainsString('https://jmsync.es/blog/articulo-publico', $xml);
        $this->assertStringNotContainsString('/admin', $xml);
        $this->assertStringNotContainsString('/api', $xml);
        $this->assertStringNotContainsString('borrador-oculto', $xml);
        $this->assertStringNotContainsString('politica-privacidad', $xml);
    }

    public function test_robots_txt_references_sitemap_and_blocks_admin_and_api(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertOk();

        $body = $response->getContent();
        $this->assertStringContainsString('Disallow: /admin', $body);
        $this->assertStringContainsString('Disallow: /api', $body);
        $this->assertStringContainsString('Sitemap: https://jmsync.es/sitemap.xml', $body);
    }

    public function test_slug_redirect_and_real_404_work(): void
    {
        Redirect::create([
            'from_path'   => '/antiguo-servicio',
            'to_path'     => '/servicios',
            'status_code' => 301,
            'is_active'   => true,
        ]);

        $this->get('/antiguo-servicio')
            ->assertStatus(301)
            ->assertRedirect('/servicios');

        $this->get('/ruta-que-no-existe-12345')
            ->assertStatus(404)
            ->assertInertia(fn ($page) => $page->component('Error/404'));
    }

    public function test_legal_pages_render_when_published_and_blog_has_blogposting_json_ld(): void
    {
        Page::ensureDefaults();

        $this->get('/politica-privacidad')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Page'));

        $author = User::factory()->create(['type' => 'human', 'name' => 'Redactor JMSync']);
        Post::create([
            'title'        => 'Guía SEO Laravel',
            'slug'         => 'guia-seo-laravel',
            'excerpt'      => 'Cómo optimizar SEO técnico en Laravel.',
            'content'      => 'Contenido completo de la guía.',
            'user_id'      => $author->id,
            'published'    => true,
            'published_at' => now()->subMinute(),
        ]);

        $html = $this->get('/blog/guia-seo-laravel')->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"BlogPosting"', $html);
        $this->assertStringContainsString('Guía SEO Laravel', $html);
    }
}
