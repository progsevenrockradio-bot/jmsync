# API del agente de ChatGPT

Esta API reproduce el acceso desplegado en JMSync. Usa tokens Bearer sin sesión y guarda únicamente el hash SHA-256 del token.

## Crear y revocar acceso

```bash
php artisan agent:create chatgpt@jmsync.es --name="ChatGPT Agent"
php artisan agent:token chatgpt@jmsync.es --name="chatgpt-prod"
php artisan agent:revoke chatgpt@jmsync.es --all
```

El token se muestra una sola vez. No lo guardes en Git, `.env` público ni en documentación.

## API

Base: `https://jmsync.es/api/v1`

En todas las peticiones usa `Authorization: Bearer TOKEN` y `Accept: application/json`.

- `GET /me`
- `GET /categories`, `GET /categories/{id}`
- `GET|POST /posts`, `GET|PUT|PATCH /posts/{id}`
- `GET|POST /projects`, `GET|PUT|PATCH /projects/{id}`
- `GET /contact-messages`, `GET /contact-messages/{id}`, `PATCH /contact-messages/{id}`

Permisos separados: `posts:read`, `posts:write`, `projects:read`, `projects:write`, `categories:read`, `contact-messages:read`, `contact-messages:write`. No se exponen usuarios, Filament, `site_settings` ni `menu_items`. Límite: 60 solicitudes por minuto.

## Sincronización con producción

Esta rama contiene el código desplegado de la API y no incluye `.env`, credenciales, tokens, base de datos ni datos privados. Revisa el diff contra `main`, ejecuta `php artisan test` y aplica las migraciones en el entorno de destino antes de publicar. Conserva las modificaciones locales y resuelve conflictos archivo por archivo; no sobrescribas `.env` ni la base de datos. La aplicación en producción sigue siendo la referencia actual hasta que se revise y fusione esta rama.
