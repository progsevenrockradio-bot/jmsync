<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site Identity
    |--------------------------------------------------------------------------
    */
    'site_name'    => env('APP_NAME', 'JMSync'),
    'site_tagline' => 'Trusted Design Partner',
    'site_logo'    => null,     // path in storage/public (managed via admin)
    'site_logo_footer' => null,

    /*
    |--------------------------------------------------------------------------
    | Header Configuration
    |--------------------------------------------------------------------------
    */
    'header' => [
        'style'           => 'default', // default | r_nav | c_nav | l_nav
        'show_top_bar'    => true,
        'top_bar_height'  => 40,
        'mid_height'      => 80,
        'show_search'     => true,
        'top_info'        => 'Elche/Alicante &nbsp;|&nbsp; <a href="mailto:contacto@jmsync.es">contacto@jmsync.es</a>',
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer Configuration
    |--------------------------------------------------------------------------
    */
    'footer' => [
        'type'        => 'default',  // default | small
        'show_logo'   => true,
        'show_nav'    => true,
        'show_social' => true,
        'show_newsletter' => false,
        'tagline'     => 'Soluciones digitales a medida en diseño, desarrollo web y estrategia digital bajo la marca JMSync.',
        'copyright'   => '&copy; ' . date('Y') . ' JMSync. Todos los derechos reservados.',
        'address'     => 'Elche/Alicante',
        'email'       => 'contacto@jmsync.es',
        'phone'       => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Icons
    |--------------------------------------------------------------------------
    */
    'social' => [
        'facebook'  => '',
        'twitter'   => '',
        'linkedin'  => 'https://www.linkedin.com/services/page/b689023327869a3609/',
        'instagram' => '',
        'youtube'   => '',
        'github'    => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation Menus
    |--------------------------------------------------------------------------
    | Fallback menus if no DB records exist yet.
    */
    'nav_primary' => [
        ['label' => 'Inicio',     'route' => 'home',            'children' => []],
        ['label' => 'Servicios',  'route' => 'services',        'children' => []],
        ['label' => 'Proyectos',  'route' => 'portfolio.index', 'children' => []],
        ['label' => 'Blog',       'route' => 'blog.index',      'children' => []],
        ['label' => 'Contacto',   'route' => 'contact',         'children' => []],
    ],

    'nav_footer' => [
        ['label' => 'Servicios',  'route' => 'services'],
        ['label' => 'Proyectos',  'route' => 'portfolio.index'],
        ['label' => 'Blog',       'route' => 'blog.index'],
        ['label' => 'Contacto',   'route' => 'contact'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Form
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'recipient_email' => env('JMSYNC_CONTACT_RECIPIENT', env('MAIL_TO_ADDRESS', 'contacto@jmsync.es')),
        'honeypot_field'  => 'website',  // spam protection
        'show_map'        => false,
        'map_embed_url'   => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO & Canonical
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'canonical_url'            => env('JMSYNC_CANONICAL_URL', 'https://jmsync.es'),
        'force_canonical_redirect' => env('JMSYNC_FORCE_CANONICAL_REDIRECT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Internationalization (Phase 2 - disabled until full EN review)
    |--------------------------------------------------------------------------
    */
    'i18n' => [
        'enabled'           => false,
        'default_locale'    => 'es',
        'supported_locales' => ['es', 'en'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Analytics & Scripts
    |--------------------------------------------------------------------------
    */
    'analytics' => [
        'google_id'      => '',
        'head_scripts'   => '',
        'body_scripts'   => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Portfolio Settings
    |--------------------------------------------------------------------------
    */
    'portfolio' => [
        'items_per_page' => 9,
        'default_filter' => 'all',
        'layout'         => 'grid', // grid | masonry
    ],

    /*
    |--------------------------------------------------------------------------
    | Blog Settings
    |--------------------------------------------------------------------------
    */
    'blog' => [
        'items_per_page' => 9,
        'show_sidebar'   => false,
        'layout'         => 'grid', // grid | list
    ],

];
