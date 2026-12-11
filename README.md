# Klam Restaurant (`klamrestaurant.com`)

Proyecto de trabajo para mantener, actualizar y desplegar la web de **Klam Restaurant**.

## Estructura
- `klam/` — Aplicación **Laravel 9** + panel de administración **Filament 2** + frontend **Vite 4 / Tailwind CSS 3**
- `public_html/` — Raíz web pública (`index.php` apunta a `../klam/`, `.htaccess`, assets compilados en `build/`)
- `db/` — Respaldo de base de datos (`u791365207_0zbdR.sql.gz`)

## Stack técnico
- **PHP:** `^8.0.2` (Hostinger corría en PHP `8.0.30`)
- **Framework:** Laravel `^9.19` + Filament `^2.0` (`BulletinResource`, `MenuResource`, `SlideResource`) + Livewire `^2.11`
- **Paquetes clave:** `mcamara/laravel-localization`, `spatie/laravel-sitemap`, `biscolab/laravel-recaptcha`, `filament/spatie-laravel-translatable-plugin`
- **Frontend:** Vite `^4.0.0`, Tailwind CSS `^3.2.6`

## Desarrollo en local
1. Instalar dependencias JS (si vas a modificar estilos/JS):
   ```bash
   cd klam
   npm install
   npm run dev
   ```
2. Importar `db/u791365207_0zbdR.sql.gz` en MySQL local (XAMPP) y ajustar `klam/.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_URL`).
3. Para compilar assets de producción:
   ```bash
   cd klam
   npm run build
   ```
   *(Copiar `klam/public_html/build/` a `public_html/build/` si el build escribe dentro de `klam/public_html/`).*

## Despliegue en un nuevo hosting
1. Crear base de datos MySQL e importar `db/u791365207_0zbdR.sql.gz`.
2. Subir `klam/` al mismo nivel que `public_html/` (o configurar el Document Root hacia `public_html/`), y subir el contenido de `public_html/` a la raíz web.
3. Actualizar `klam/.env` con `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.klamrestaurant.com`, las nuevas credenciales `DB_*` y `MAIL_*`.
4. Recrear el enlace simbólico de `storage` y limpiar/cachear configuración:
   ```bash
   ln -s ../klam/storage/app/public public_html/storage
   cd klam
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
