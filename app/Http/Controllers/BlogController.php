<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Services\HtmlSanitizer;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(): Response
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $isEn = $locale === 'en';

        $perPage    = config('jmsync.blog.items_per_page', 9);
        $categories = Category::blog()->get()->map(fn($c) => [
            'id'   => $c->id,
            'name' => $c->localizedName($locale),
            'slug' => $c->slug,
        ]);

        $posts = Post::published()->locale($locale)
            ->with('category', 'author')
            ->orderByDesc('published_at')
            ->paginate($perPage)
            ->through(fn($p) => [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'excerpt'        => $p->excerpt,
                'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
                'category'       => $p->category?->localizedName($locale),
                'category_slug'  => $p->category?->slug,
                'author'         => $p->author?->name,
                'published_at'   => $isEn
                    ? $p->published_at?->format('M d, Y')
                    : $p->published_at?->format('d M Y'),
                'reading_time'   => $p->reading_time,
            ]);

        $page = null;
        try {
            $page = Page::published()->locale($locale)
                ->where(fn ($q) => $q->where('translation_group', 'blog')
                    ->orWhere('slug', $isEn ? 'blog-en' : 'blog'))
                ->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        return Inertia::render('Blog/Index', [
            'posts'       => $posts,
            'categories'  => $categories,
            'pageContent' => [
                'hero_title'    => $page?->hero_title ?: ($isEn ? 'Technology tips and solutions' : 'Consejos y soluciones tecnológicas'),
                'hero_subtitle' => $page?->hero_subtitle ?: ($isEn
                    ? 'Practical ideas for maintaining your systems, protecting your data and getting more from technology, with clear, verifiable explanations.'
                    : 'Ideas prácticas para mantener tus equipos, cuidar tus datos y aprovechar mejor la tecnología, con explicaciones concretas y comprobables.'),
            ],
        ]);
    }

    public function show(Post $post): Response
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $isEn = $locale === 'en';

        abort_unless(
            $post->published
                && $post->locale === $locale
                && ($post->published_at === null || $post->published_at->lte(now())),
            404
        );

        $post->load('category', 'author');

        $relatedPosts = Post::published()->locale($locale)
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get()
            ->map(fn($p) => [
                'id'             => $p->id,
                'title'          => $p->title,
                'slug'           => $p->slug,
                'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
                'published_at'   => $isEn
                    ? $p->published_at?->format('M d, Y')
                    : $p->published_at?->format('d M Y'),
            ]);

        return Inertia::render('Blog/Show', [
            'post' => [
                'id'             => $post->id,
                'title'          => $post->title,
                'slug'           => $post->slug,
                'excerpt'        => $post->excerpt,
                'content'        => HtmlSanitizer::sanitize($post->content),
                'featured_image' => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
                'category'       => $post->category?->localizedName($locale),
                'category_slug'  => $post->category?->slug,
                'author'         => $post->author?->name,
                'published_at'   => $isEn
                    ? $post->published_at?->format('F d, Y')
                    : $post->published_at?->format('d \d\e F \d\e Y'),
                'reading_time'   => $post->reading_time,
                'tags'           => $post->tags ?? [],
            ],
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
