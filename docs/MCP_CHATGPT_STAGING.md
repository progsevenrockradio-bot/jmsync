# JMSync MCP en staging

Implementación para Streamable HTTP en `/mcp`, con OAuth 2.1 Authorization Code + PKCE S256. Los tokens se almacenan únicamente como hashes, expiran y se pueden revocar eliminando el registro en `mcp_oauth_tokens`. No se expone Bearer de la API Laravel al asistente.

## Seguridad

El consentimiento requiere una sesión humana autenticada. El agente reutiliza el usuario autorizado y recibe solo scopes aprobados. No hay herramienta para enviar respuestas a contactos: el asistente solo lista, consulta y marca leído/no leído. No se exponen usuarios, Filament, configuración, SQL, terminal, archivos ni base de datos.

## Endpoints

- `/.well-known/oauth-protected-resource`
- `/.well-known/oauth-authorization-server`
- `/oauth/register`, `/oauth/authorize`, `/oauth/token`
- `/mcp` mediante Streamable HTTP

## Herramientas

Identidad, blog (lectura, borradores, publicación separada), portfolio, categorías y contactos. La publicación requiere `posts:publish`, independiente de `posts:write`.

## CI / MCP Inspector

El workflow `mcp-ci.yml` instala PHP, Composer y Node en GitHub Actions, usa SQLite aislado, ejecuta migraciones, tests Laravel y el Inspector MCP contra el servidor local. El entorno de staging no se ha desplegado y producción no se modifica. Antes de desplegar, revisar la diferencia contra la rama base, configurar la URL pública de staging y aprobar expresamente el despliegue.
