<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BilingualEsEnTest extends TestCase
{
    use RefreshDatabase;

    public function test_spanish_and_english_core_routes_render_with_proper_lang_canonical_and_hreflang(): void
    {
        Page::ensureDefaults();

        $esHome = $this->get('/');
        $esHome->assertOk()
            ->assertSee('<html lang="es"', false)
            ->assertSee('<meta property="og:locale" content="es_ES"', false)
            ->assertSee('<link rel="canonical" href="https://jmsync.es/"', false)
            ->assertSee('<link rel="alternate" hreflang="es" href="https://jmsync.es/"', false)
            ->assertSee('<link rel="alternate" hreflang="en" href="https://jmsync.es/en"', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="https://jmsync.es/"', false);

        $enHome = $this->get('/en');
        $enHome->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('<meta property="og:locale" content="en_US"', false)
            ->assertSee('<link rel="canonical" href="https://jmsync.es/en"', false)
            ->assertSee('<link rel="alternate" hreflang="es" href="https://jmsync.es/"', false)
            ->assertSee('<link rel="alternate" hreflang="en" href="https://jmsync.es/en"', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="https://jmsync.es/"', false);

        foreach (['/en/services', '/en/portfolio', '/en/blog', '/en/contact', '/en/legal-notice', '/en/privacy-policy', '/en/cookies-policy'] as $enRoute) {
            $this->get($enRoute)
                ->assertOk()
                ->assertSee('<html lang="en"', false);
        }
    }

    public function test_projects_and_posts_are_strictly_filtered_by_locale(): void
    {
        $cat = Category::create(['name' => 'Diseño Web', 'slug' => 'web-design', 'type' => 'portfolio', 'order' => 1]);

        $esProject = Project::create([
            'title'             => 'Proyecto Español',
            'slug'              => 'proyecto-espanol',
            'locale'            => 'es',
            'translation_group' => 'proj-1',
            'excerpt'           => 'Resumen ES',
            'description'       => '<p>Detalle ES</p>',
            'category_id'       => $cat->id,
            'published'         => true,
            'featured'          => true,
            'order'             => 1,
        ]);

        $enProject = Project::create([
            'title'             => 'English Project',
            'slug'              => 'english-project',
            'locale'            => 'en',
            'translation_group' => 'proj-1',
            'excerpt'           => 'Summary EN',
            'description'       => '<p>Detail EN</p>',
            'category_id'       => $cat->id,
            'published'         => true,
            'featured'          => true,
            'order'             => 1,
        ]);

        // Spanish routes only see ES project
        $this->get('/portfolio')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Portfolio/Index')
                ->has('projects', 1)
                ->where('projects.0.title', 'Proyecto Español')
            );

        $this->get('/portfolio/' . $esProject->slug)->assertOk()
            ->assertSee('<link rel="alternate" hreflang="en" href="https://jmsync.es/en/portfolio/english-project"', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="https://jmsync.es/portfolio/proyecto-espanol"', false);

        $this->get('/portfolio/' . $enProject->slug)->assertNotFound();

        // English routes only see EN project
        $this->get('/en/portfolio')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Portfolio/Index')
                ->has('projects', 1)
                ->where('projects.0.title', 'English Project')
            );

        $this->get('/en/portfolio/' . $enProject->slug)->assertOk()
            ->assertSee('<link rel="alternate" hreflang="es" href="https://jmsync.es/portfolio/proyecto-espanol"', false);

        $this->get('/en/portfolio/' . $esProject->slug)->assertNotFound();
    }

    public function test_draft_translations_are_excluded_from_hreflang_and_sitemap(): void
    {
        Page::ensureDefaults();

        $cat = Category::create(['name' => 'Diseño Web', 'slug' => 'web-design', 'type' => 'portfolio', 'order' => 1]);

        $esProject = Project::create([
            'title'             => 'Proyecto Publicado ES',
            'slug'              => 'proyecto-publicado-es',
            'locale'            => 'es',
            'translation_group' => 'proj-draft-test',
            'excerpt'           => 'Resumen ES',
            'description'       => '<p>Detalle ES</p>',
            'category_id'       => $cat->id,
            'published'         => true,
        ]);

        $enDraftProject = Project::create([
            'title'             => 'Draft English Project',
            'slug'              => 'draft-english-project',
            'locale'            => 'en',
            'translation_group' => 'proj-draft-test',
            'excerpt'           => 'Summary EN',
            'description'       => '<p>Detail EN</p>',
            'category_id'       => $cat->id,
            'published'         => false,
        ]);

        // ES page must NOT emit hreflang="en" for a draft EN translation
        $this->get('/portfolio/' . $esProject->slug)
            ->assertOk()
            ->assertDontSee('draft-english-project');

        // Draft EN project returns 404
        $this->get('/en/portfolio/' . $enDraftProject->slug)->assertNotFound();

        // Sitemap includes published ES & EN pages and published ES project, but NOT draft EN project or legal noindex pages
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk()
            ->assertSee('<loc>https://jmsync.es/</loc>', false)
            ->assertSee('<loc>https://jmsync.es/en</loc>', false)
            ->assertSee('<loc>https://jmsync.es/en/services</loc>', false)
            ->assertSee('<loc>https://jmsync.es/portfolio/proyecto-publicado-es</loc>', false)
            ->assertDontSee('draft-english-project')
            ->assertDontSee('legal-notice')
            ->assertDontSee('aviso-legal');
    }

    public function test_english_contact_form_stores_message_and_sends_email(): void
    {
        Mail::fake();
        config(['jmsync.contact.recipient_email' => 'contacto@jmsync.es']);

        $response = $this->post('/en/contact', [
            'name'    => 'John Doe',
            'email'   => 'john@example.com',
            'phone'   => '+34 600000000',
            'subject' => 'Bilingual inquiry',
            'message' => 'Hello, I would like information about IT support.',
        ]);

        $response->assertRedirect(route('en.contact'))
            ->assertSessionHas('success', 'Message sent! We will get back to you soon.');

        $this->assertDatabaseHas('contact_messages', [
            'email'   => 'john@example.com',
            'subject' => 'Bilingual inquiry',
        ]);

        Mail::assertSent(ContactMessageReceived::class, function ($mail) {
            return $mail->hasTo('contacto@jmsync.es');
        });
    }

    public function test_services_pages_render_nine_services_across_three_families_in_vue_and_ssr_html(): void
    {
        Page::ensureDefaults();

        $es = $this->get('/servicios');
        $es->assertOk()
            ->assertSee('Soporte técnico y reparación de equipos', false)
            ->assertSee('Redes domésticas y domótica', false)
            ->assertSee('href="#soporte"', false)
            ->assertSee('href="#web"', false)
            ->assertSee('href="#integracion"', false)
            ->assertSee('https://www.linkedin.com/services/page/b689023327869a3609/', false)
            ->assertInertia(fn ($page) => $page
                ->component('Services')
                ->has('serviceGroups', 3)
                ->has('serviceGroups.0.cards', 4)
                ->has('serviceGroups.1.cards', 3)
                ->has('serviceGroups.2.cards', 2)
                ->where('serviceGroups.0.tone', 'gold')
                ->where('serviceGroups.1.tone', 'cyan')
                ->where('serviceGroups.2.tone', 'blue')
            );

        $en = $this->get('/en/services');
        $en->assertOk()
            ->assertSee('Technical support and equipment repair', false)
            ->assertSee('Home networks and smart home', false)
            ->assertSee('href="#support"', false)
            ->assertSee('href="#web"', false)
            ->assertSee('href="#integration"', false)
            ->assertSee('href="/en/contact"', false)
            ->assertInertia(fn ($page) => $page
                ->component('Services')
                ->has('serviceGroups', 3)
                ->has('serviceGroups.0.cards', 4)
                ->has('serviceGroups.1.cards', 3)
                ->has('serviceGroups.2.cards', 2)
            );
    }
}
