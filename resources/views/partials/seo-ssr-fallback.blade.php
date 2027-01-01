@php
    $props = $page['props'] ?? [];
    $component = $page['component'] ?? '';
    $navPrimary = $props['nav']['primary'] ?? [];
    $navFooter = $props['nav']['footer'] ?? [];
    $heading = $seo['og_title'] ?? $seo['title'] ?? 'JMSync';

    if ($component === 'Home') {
        $heading = $props['homeContent']['hero_title'] ?? 'Soluciones informáticas para tu negocio';
    } elseif ($component === 'Services') {
        $heading = $props['pageContent']['hero_title'] ?? 'Servicios tecnológicos para empresas y profesionales';
    } elseif ($component === 'Portfolio/Index') {
        $heading = $props['pageContent']['hero_title'] ?? 'Proyectos y soluciones tecnológicas';
    } elseif ($component === 'Portfolio/Show') {
        $heading = $props['project']['title'] ?? $heading;
    } elseif ($component === 'Blog/Index') {
        $heading = $props['pageContent']['hero_title'] ?? 'Consejos y soluciones tecnológicas';
    } elseif ($component === 'Blog/Show') {
        $heading = $props['post']['title'] ?? $heading;
    } elseif ($component === 'Contact') {
        $heading = $props['pageContent']['hero_title'] ?? 'Hablemos de tu proyecto';
    } elseif ($component === 'Page') {
        $heading = $props['cmsPage']['hero_title'] ?? $props['cmsPage']['title'] ?? $heading;
    }
@endphp
<div class="ssr-initial-shell">
    <header>
        <nav aria-label="Navegación principal">
            <a href="/">JMSync</a>
            @foreach($navPrimary as $item)
                <a href="{{ $item['href'] ?? '/' }}">{{ $item['label'] ?? '' }}</a>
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
                <h2>Portfolio destacado</h2>
                <ul>
                    @foreach($props['featuredProjects'] as $project)
                        <li><a href="/portfolio/{{ $project['slug'] }}">{{ $project['title'] }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if($component === 'Home' && !empty($props['latestPosts']))
            <section>
                <h2>Últimas noticias</h2>
                <ul>
                    @foreach($props['latestPosts'] as $post)
                        <li><a href="/blog/{{ $post['slug'] }}">{{ $post['title'] }}</a></li>
                    @endforeach
                </ul>
            </section>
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
        <nav aria-label="Navegación legal y pie de página">
            @foreach($navFooter as $item)
                <a href="{{ $item['href'] ?? '/' }}">{{ $item['label'] ?? '' }}</a>
            @endforeach
            <a href="/aviso-legal">Aviso Legal</a>
            <a href="/politica-privacidad">Política de Privacidad</a>
            <a href="/politica-cookies">Política de Cookies</a>
        </nav>
    </footer>
</div>

