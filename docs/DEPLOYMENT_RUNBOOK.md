# Procedimiento de Despliegue y Reversión Verificable — JMSync

Rama a desplegar tras aprobación: `fix/jmsync-audit-contact-panel`

> **Reglas obligatorias**:
> - No ejecutar nunca `migrate:fresh` ni `db:seed` general en producción.
> - No activar MCP ni subir `.env`, tokens, contraseñas o volcados de base de datos a GitHub.
> - No confirmar el funcionamiento del formulario de contacto hasta verificar la llegada del correo `TEST` al buzón profesional.

---

## 1. Respaldos verificables previos al despliegue

Ejecutar en el servidor de producción **antes** de modificar código o base de datos:

```bash
BACKUP_DIR="/home/<usuario>/backups/jmsync_$(date +%Y%m%d_%H%M%S)"
mkdir -p "$BACKUP_DIR"

# 1.1 Respaldo de código, public/build y .env actual (fuera del repositorio)
git rev-parse HEAD > "$BACKUP_DIR/commit_anterior.txt"
tar -czf "$BACKUP_DIR/codigo_y_build.tar.gz" --exclude=vendor --exclude=node_modules .
cp .env "$BACKUP_DIR/.env.bak"

# 1.2 Respaldo de base de datos MySQL/MariaDB
mysqldump --single-transaction --routines --triggers -u "<DB_USER>" -p "<DB_NAME>" > "$BACKUP_DIR/db_pre_deploy.sql"

# 1.3 Verificación de integridad de respaldos
sha256sum "$BACKUP_DIR/codigo_y_build.tar.gz" "$BACKUP_DIR/db_pre_deploy.sql" > "$BACKUP_DIR/SHA256SUMS"
sha256sum -c "$BACKUP_DIR/SHA256SUMS"
ls -lh "$BACKUP_DIR"
test -s "$BACKUP_DIR/db_pre_deploy.sql" && tail -n 5 "$BACKUP_DIR/db_pre_deploy.sql"
```

---

## 2. Despliegue autorizado

1. Actualizar código desde la rama aprobada (tras fusionar el PR en `main` o haciendo checkout de la rama):
   ```bash
   git fetch origin
   git checkout main
   git pull origin main
   ```
2. Instalar dependencias PHP de producción sin desarrollo:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
3. Configurar en `.env` (sin versionar) el destinatario privado del formulario de contacto y la URL canónica:
   ```env
   JMSYNC_CONTACT_RECIPIENT=contacto@jmsync.es
   JMSYNC_CANONICAL_URL=https://jmsync.es
   JMSYNC_FORCE_CANONICAL_REDIRECT=true
   ```
4. Ejecutar únicamente las nuevas migraciones y la inicialización idempotente (conserva datos y borradores existentes):
   ```bash
   php artisan migrate --force
   php artisan jmsync:init-settings
   ```
5. Limpiar y reconstruir cachés de Laravel y Filament:
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan filament:cache-components
   ```

---

## 3. Verificación post-despliegue

1. **Redirección canónica y SEO**:
   - `curl -I https://www.jmsync.es/servicios` → `301` hacia `https://jmsync.es/servicios`.
   - `curl -s https://jmsync.es/sitemap.xml` → XML `200`, sin `/admin`, `/api`, ni borradores.
   - `curl -s https://jmsync.es/robots.txt` → incluye `Disallow: /admin`, `Disallow: /api` y `Sitemap: https://jmsync.es/sitemap.xml`.
   - `curl -I https://jmsync.es/ruta-inexistente-prueba` → HTTP `404`.
2. **Panel Filament**:
   - Iniciar sesión con cuenta humana → acceso correcto a `/admin`, `Páginas y SEO`, `Redirecciones SEO`, `Ajustes del Sitio` y `Contact Messages`.
   - Confirmar que cuentas `agent` reciben `403` en `/admin`.
3. **Prueba real de formulario de contacto (`TEST`)**:
   - Enviar un mensaje desde `https://jmsync.es/contacto` identificado con asunto `TEST`.
   - Confirmar que aparece en `Contact Messages` de Filament y **confirmar recepción en el buzón `contacto@jmsync.es`**.
4. **Lighthouse sobre producción**:
   - Ejecutar Lighthouse móvil y escritorio tras el despliegue sobre HTTPS/Brotli.

---

## 4. Plan de reversión verificable

Si ocurre cualquier fallo funcional o de rendimiento tras el despliegue:

```bash
# 4.1 Restaurar código al commit exacto anterior
PREV_COMMIT=$(cat "$BACKUP_DIR/commit_anterior.txt")
git checkout "$PREV_COMMIT"
composer install --no-dev --optimize-autoloader

# 4.2 Restaurar base de datos desde respaldo verificado (solo si hubo cambios en BD)
sha256sum -c "$BACKUP_DIR/SHA256SUMS"
mysql -u "<DB_USER>" -p "<DB_NAME>" < "$BACKUP_DIR/db_pre_deploy.sql"

# Alternativa selectiva (sin borrar datos de posts, proyectos, borradores, ajustes ni mensajes):
# Revertir únicamente las 3 migraciones nuevas de páginas/SEO en orden inverso:
# php artisan migrate:rollback --path=database/migrations/2026_01_01_000003_add_locale_to_pages_table.php
# php artisan migrate:rollback --path=database/migrations/2026_01_01_000002_create_redirects_table.php
# php artisan migrate:rollback --path=database/migrations/2026_01_01_000001_create_pages_table.php
# (Conservar 2025_01_02_000001_add_type_to_users_table y 2025_01_02_000002_create_api_tokens_table de la API de producción)

# 4.3 Restaurar .env y limpiar cachés
cp "$BACKUP_DIR/.env.bak" .env
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

