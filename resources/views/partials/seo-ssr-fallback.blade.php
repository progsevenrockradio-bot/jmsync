@php
    $props = $page['props'] ?? [];
    $component = $page['component'] ?? '';
    $locale = $props['locale'] ?? ($seo['locale'] ?? 'es');
    $isEn = $locale === 'en';
    $prefix = $isEn ? '/en' : '';
    $navPrimary = $props['nav']['primary'] ?? [];
    $navFooter = $props['nav']['footer'] ?? [];
    $heading = $seo['og_title'] ?? $seo['title'] ?? 'JMSync';

    if ($component === 'Home') {
        $heading = $props['homeContent']['hero_title'] ?? ($isEn ? 'IT solutions for your business' : 'Soluciones informáticas para tu negocio');
    } elseif ($component === 'Services') {
        $heading = $props['pageContent']['hero_title'] ?? ($isEn ? 'Technology services for businesses and professionals' : 'Servicios tecnológicos para empresas y profesionales');
    } elseif ($component === 'Portfolio/Index') {
        $heading = $props['pageContent']['hero_title'] ?? ($isEn ? 'Projects and technology solutions' : 'Proyectos y soluciones tecnológicas');
    } elseif ($component === 'Portfolio/Show') {
        $heading = $props['project']['title'] ?? $heading;
    } elseif ($component === 'Blog/Index') {
        $heading = $props['pageContent']['hero_title'] ?? ($isEn ? 'Technology tips and solutions' : 'Consejos y soluciones tecnológicas');
    } elseif ($component === 'Blog/Show') {
        $heading = $props['post']['title'] ?? $heading;
    } elseif ($component === 'Contact') {
        $heading = $props['pageContent']['hero_title'] ?? ($isEn ? "Let's talk about your project" : 'Hablemos de tu proyecto');
    } elseif ($component === 'Page') {
        $heading = $props['cmsPage']['hero_title'] ?? $props['cmsPage']['title'] ?? $heading;
    }
@endphp
<div class="ssr-initial-shell">
    <header>
        <nav aria-label="{{ $isEn ? 'Primary navigation' : 'Navegación principal' }}">
            <a href="{{ $isEn ? '/en' : '/' }}">JMSync</a>
            @foreach($navPrimary as $item)
                <a href="{{ $item['href'] ?? ($isEn ? '/en' : '/') }}">{{ $item['label'] ?? '' }}</a>
            @endforeach
        </nav>
    </header>
    <main id="main-content">
        <h1>{{ $heading }}</h1>
        @if(!empty($seo['description']))
            <p>{{ $seo['description'] }}</p>
        @endif

        @if($component === 'Home' && !empty($props['featuredProjects']))
            <section>
                <h2>{{ $isEn ? 'Featured portfolio' : 'Portfolio destacado' }}</h2>
                <ul>
                    @foreach($props['featuredProjects'] as $project)
                        <li><a href="{{ $prefix }}/portfolio/{{ $project['slug'] }}">{{ $project['title'] }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if($component === 'Home' && !empty($props['latestPosts']))
            <section>
                <h2>{{ $isEn ? 'Latest posts' : 'Últimas noticias' }}</h2>
                <ul>
                    @foreach($props['latestPosts'] as $post)
                        <li><a href="{{ $prefix }}/blog/{{ $post['slug'] }}">{{ $post['title'] }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if($component === 'Services' && !empty($props['serviceGroups']))
            <nav aria-label="{{ $isEn ? 'Service categories' : 'Categorías de servicios' }}">
                @foreach($props['serviceGroups'] as $group)
                    <a href="#{{ $group['id'] }}">{{ $group['num'] }} {{ $group['chip_label'] }}</a>
                @endforeach
            </nav>
            @foreach($props['serviceGroups'] as $group)
                <section id="{{ $group['id'] }}">
                    <h2>{{ $group['heading'] }}</h2>
                    <p>{{ $group['sub'] }}</p>
                    @foreach($group['cards'] ?? [] as $card)
                        <article id="{{ $card['id'] }}">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['desc'] }}</p>
                            <a href="{{ $card['cta_href'] }}">{{ $card['cta_label'] }}</a>
                            <a href="{{ $card['linkedin_href'] }}" target="_blank" rel="noopener noreferrer">{{ $card['linkedin_label'] }}</a>
                        </article>
                    @endforeach
                </section>
            @endforeach
        @endif

        @if($component === 'Blog/Show' && !empty($props['post']['content']))
            <article>{!! $props['post']['content'] !!}</article>
        @elseif($component === 'Portfolio/Show' && !empty($props['project']['description']))
            <article>{!! $props['project']['description'] !!}</article>
        @elseif($component === 'Page' && !empty($props['cmsPage']['body']))
            <article>{{ $props['cmsPage']['body'] }}</article>
        @endif
    </main>
    <footer>
        @if(!empty($props['site']['footer']['address']))
            <p>{{ $props['site']['footer']['address'] }}</p>
        @endif
        @if(!empty($props['site']['footer']['email']))
            <p><a href="mailto:{{ $props['site']['footer']['email'] }}">{{ $props['site']['footer']['email'] }}</a></p>
        @endif
        <nav aria-label="{{ $isEn ? 'Legal and footer navigation' : 'Navegación legal y pie de página' }}">
            @foreach($navFooter as $item)
                <a href="{{ $item['href'] ?? ($isEn ? '/en' : '/') }}">{{ $item['label'] ?? '' }}</a>
            @endforeach
            @if($isEn)
                <a href="/en/legal-notice">Legal Notice</a>
                <a href="/en/privacy-policy">Privacy Policy</a>
                <a href="/en/cookies-policy">Cookies Policy</a>
            @else
                <a href="/aviso-legal">Aviso Legal</a>
                <a href="/politica-privacidad">Política de Privacidad</a>
                <a href="/politica-cookies">Política de Cookies</a>
            @endif
        </nav>
    </footer>
</div>
