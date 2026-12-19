# Klam Restaurant (`klamrestaurant.com`)

Proyecto de trabajo para mantener, actualizar y desplegar la web de **Klam Restaurant**.

## Estructura
- `klam/` — Aplicación **Laravel 12** + panel de administración **Filament 3** + frontend **Vite 6 / Tailwind CSS 3.4**
- `public_html/` — Raíz web pública (`index.php` apunta a `../klam/`, `.htaccess`, `favicon.svg`, logo SVG, assets compilados en `build/`, `css/filament/` y `js/filament/`)
- `db/` — Respaldos de base de datos (excluidos de Git)

## Stack técnico
- **PHP:** `^8.2` (desarrollo local y hosting OVH en **PHP 8.4**)
- **Framework:** Laravel `^12.0` + Filament `^3.2` (`BulletinResource`, `MenuResource`, `SlideResource`) + Livewire `^3.0`
- **Paquetes clave:** `mcamara/laravel-localization ^2.3`, `spatie/laravel-sitemap ^7.0`, `filament/spatie-laravel-translatable-plugin ^3.2`
- **Frontend:** Vite `^6.0`, `laravel-vite-plugin ^1.0`, Tailwind CSS `^3.4`

## Desarrollo en local (Laragon)
1. VirtualHost apuntando a `C:/Proyectos/klamrestaurant/public_html` (ej. `http://klamrestaurant.test`).
2. Importar `db/klam_local_backup.sql` (o `db/u791365207_0zbdR.sql.gz`) en MySQL local (`klam_local`, collation `utf8mb4_unicode_ci`) y ajustar `klam/.env`.
3. Crear el enlace de `storage` en Windows (si no existe):
   ```powershell
   New-Item -ItemType Junction -Path "public_html\storage" -Target "klam\storage\app\public"
   ```
4. Para modificar estilos/JS:
   ```powershell
   cd klam
   npm install
   npm run dev
   ```
5. Para compilar assets de producción (escribe directamente en `../public_html/build/`):
   ```powershell
   cd klam
   npm run build
   ```

## Despliegue en hosting compartido de OVH

### 1. Configuración en el panel de OVH
- En **Web Cloud → Alojamientos → Multisite**, apunta la **carpeta raíz** del dominio a `public_html` (o `<subcarpeta>/public_html` si clonas el repo dentro de una subcarpeta).
- Configura **PHP 8.4** (en el panel de OVH o mediante `.ovhconfig` en la raíz del hosting):
  ```ini
  app.engine=php
  app.engine.version=8.4
  http.firewall=none
  environment=production
  container.image=stable64
  ```
- Crea la base de datos MySQL en OVH (`utf8mb4_unicode_ci`) e importa el respaldo desde phpMyAdmin de OVH.

### 2. Subir el código con Git (por SSH)
```bash
git clone https://github.com/cagidiaz/klamrestaurant.git .
cd klam
composer install --no-dev --optimize-autoloader
```
*(No necesitas Node.js ni `npm` en OVH: los assets de Vite y Filament ya están compilados en `public_html/`).*

### 3. Configurar `klam/.env` en producción
```env
APP_NAME=Klam
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.klamrestaurant.com

DB_CONNECTION=mysql
DB_HOST=<host-mysql-ovh>
DB_PORT=3306
DB_DATABASE=<bd-ovh>
DB_USERNAME=<usuario-ovh>
DB_PASSWORD=<password-ovh>
```
*(Añade también `MAIL_*` y `RECAPTCHA_SITE_KEY` si usas el formulario de contacto con reCAPTCHA).*

### 4. Subir archivos de `storage` y crear enlace simbólico
- Sube por **SFTP/FileZilla** el contenido de `klam/storage/app/public/` (86 archivos, ~61 MB) a `klam/storage/app/public/` en OVH.
- Crea el enlace simbólico en `public_html/storage`:
  ```bash
  ln -s ../klam/storage/app/public public_html/storage
  ```

### 5. Generar cachés de producción
```bash
cd klam
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan icons:cache
php artisan filament:cache-components
```

### Actualizaciones futuras
```bash
git pull origin main
cd klam
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan icons:cache
php artisan filament:cache-components
```
