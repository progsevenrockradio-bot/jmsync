# Auditoría SEO, Rendimiento y Accesibilidad — JMSync (01/01/2027)

Rama: `fix/jmsync-audit-contact-panel` (basada en `origin/feature/chatgpt-agent-api-sync`).

## 1. Resumen de mejoras implementadas

### P0 — SEO técnico e indexación
- **HTML inicial indexable**: `resources/views/app.blade.php` y `resources/views/partials/seo-ssr-fallback.blade.php` renderizan en servidor `<title>`, `<meta name="description">`, `<meta name="robots">`, `<link rel="canonical">`, Open Graph, Twitter Card, JSON-LD (`Organization`, `BreadcrumbList` y `BlogPosting` en artículos) y estructura semántica (`<header>`, `<nav>`, `<h1>`, `<main>`, enlaces internos y `<footer>`) dentro de `#app`, reemplazada limpiamente al montar Vue/Inertia.
- **Canonical HTTPS sin `www` y 301 preservando ruta**: `CanonicalRedirectMiddleware` + regla en `public/.htaccess`.
- **Sitemap dinámico y `robots.txt`**: `SitemapController` (`/sitemap.xml` y `/robots.txt`) + `public/robots.txt`, excluyendo `/admin`, `/api`, borradores y páginas `noindex`.
- **SEO y contenido editable desde Filament**: modelos y recursos `Page` (`PageResource`), `Redirect` (`RedirectResource`) y campos `meta` en `PostResource` y `ProjectResource`.
- **404 real**: `bootstrap/app.php` renderiza `Error/404` con HTTP `404` para rutas inexistentes.

### P1 — Rendimiento, CSS/JS y WCAG 2.2
- **Reducción de bundle**:
  - CSS principal (`app.css`): **379.30 kB** (56.98 kB gzip) → **57.59 kB** (**12.92 kB gzip**, -84.8% sin comprimir / -77.3% gzip).
  - JS principal (`app.js`): **354.31 kB** (122.42 kB gzip) → **268.06 kB** (**92.42 kB gzip**, -24.3% sin comprimir).
- **Fuentes Google Fonts**: reducidas a los pesos utilizados (`Inter: 400,500,600` y `Outfit: 400,600,700,800`) con `display=swap`.
- **Accesibilidad (WCAG 2.2)**: eliminado `maximum-scale=1` del viewport, añadido `skip-link` hacia `#main-content`, focos visibles (`:focus-visible`), contraste mejorado, etiquetas `<label for>` explícitas, `autocomplete`, `aria-invalid` y `aria-describedby` en `Contact.vue`, y `loading="lazy"` + `decoding="async"` en imágenes bajo el pliegue.

### P2 — Contenido, legal y privacidad
- Páginas legales editables en Filament (`aviso-legal`, `politica-privacidad`, `politica-cookies`) y bloques editables de Inicio/Sobre mí/CTAs en `Page` (`home`).
- Eliminadas marcas y reseñas de plantilla (`fiverr. ⭐ 5.0`, logos ficticios) y teléfonos ficticios.
- Aviso de privacidad enlazado en `Contact.vue` hacia `/politica-privacidad`.

---

## 2. Comparativa Lighthouse (Antes en Producción vs. Después en Entorno Optimizado)

> Nota: Las mediciones *Después* se ejecutaron sobre el servidor local HTTP (`http://jmsync.jmfn8n.top:8088`, sin HTTPS ni Brotli de producción), lo que penaliza `Best Practices` (78 por HTTP local) y latencia de red simulada en `LCP` móvil.

### Inicio (`/`) — 3 ejecuciones
| Escenario | Performance | Accessibility | Best Practices | SEO | FCP | LCP | TBT | CLS |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Antes Móvil (Run 1–3) | 89 / 93 / 97 | 80 | 100 | 82 | 2.1–2.5 s | 2.1–2.5 s | 10–270 ms | 0.003 |
| Después Móvil (Run 1–3) | 88 / 88 / 87 | **95** | 78 (HTTP local) | **100** | 2.8–2.9 s | 3.2–3.3 s | 10–50 ms | 0.003 |
| Antes Escritorio (Run 1–3) | 100 / 99 / 97 | 67 | 100 | 82 | 0.5–0.9 s | 0.5–0.9 s | 0 ms | 0.001 |
| Después Escritorio (Run 1–3) | **99 / 99 / 99** | **95** | 78 (HTTP local) | **100** | 0.7 s | 0.8 s | 0 ms | 0.002 |

### Páginas internas (Después)
| Página | Móvil (Perf / Acc / SEO) | Escritorio (Perf / Acc / SEO) |
|---|---:|---:|
| `/servicios` | 89 / **100** / **100** | **99** / **100** / **100** |
| `/portfolio` | **93** / **100** / **100** | **99** / **100** / **100** |
| `/blog` | 87 / **90** / **100** | **99** / **90** / **100** |
| `/contacto` (antes móvil: 96 / 86 / 82) | 88 / **100** / **100** | **99** / **100** / **100** |

---

## 3. Pruebas automatizadas

- `php artisan test`: **21 passed (179 assertions)** (`ExampleTest`, `AgentApiTest`, `AdminPanelAccessTest`, `SiteSettingsFooterTest`, `ContactFormTest`, `SeoOptimizationTest`).
- `npm run build`: **Exit code 0** (`775 modules transformed`).

---

## 4. Plan de reversión

1. Revertir el código al commit anterior de producción (`git checkout <commit-previo>`) y restaurar la copia de seguridad de archivos y `public/build/`.
2. Ejecutar `php artisan optimize:clear`.
3. Si se ejecutaron las migraciones `2026_01_01_000001_create_pages_table` y `2026_01_01_000002_create_redirects_table`, restaurar el respaldo de base de datos o ejecutar `php artisan migrate:rollback --step=2` (sin usar `migrate:fresh`).

