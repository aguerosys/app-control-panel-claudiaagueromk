# App Control Panel (Laravel)

Panel de control para administrar contenido (ej. fotos de trabajos) del sitio.

Este README está enfocado en **cómo desplegar en un servidor** paso a paso.

## Requisitos

- Servidor Linux (ej. Ubuntu) o hosting con soporte Laravel.
- PHP **>= 8.1** + extensiones comunes: `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `curl`, `fileinfo`.
- Composer.
- Node.js (para build de assets con Vite) o alternativa de build local.
- MySQL/MariaDB.
- Nginx o Apache.

## 1) Preparar el servidor

1. Crear una base de datos y usuario (MySQL).
2. Crear un directorio para el proyecto, por ejemplo:

   ```bash
   sudo mkdir -p /var/www/app-control-panel
   sudo chown -R $USER:$USER /var/www/app-control-panel
   ```

3. Subir el código al servidor (git, rsync, FTP, etc.).

> Importante: el **DocumentRoot** del sitio debe apuntar al directorio `public/`.

## 2) Instalar dependencias PHP

Dentro del directorio del proyecto:

```bash
composer install --no-dev --optimize-autoloader
```

> Nota: si en tu deploy ya existe la carpeta `vendor/` (no recomendado), igualmente se sugiere correr `composer install` para asegurar dependencias correctas.

## 3) Configurar el entorno (.env)

1. Crear el archivo `.env` en el servidor:

   ```bash
   cp .env.example .env
   ```

2. Editar variables principales (mínimo):

   - `APP_NAME`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://tu-dominio.com`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

3. Generar la key:

   ```bash
   php artisan key:generate
   ```

## 4) Permisos de carpetas

Laravel necesita escritura en `storage/` y `bootstrap/cache/`:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwx storage bootstrap/cache
```

> En algunos servidores el usuario del webserver puede ser `www-data`, `nginx`, `apache` o el usuario del hosting. Ajustar según corresponda.

## 5) Storage público (uploads)

Este panel guarda imágenes en el disco `public` (por ejemplo `storage/app/public/work-photos`).

Crear el symlink:

```bash
php artisan storage:link
```

Verificar que exista y sea accesible: `public/storage`.

## 6) Migraciones

Ejecutar migraciones en producción:

```bash
php artisan migrate --force
```

## 7) Build de assets (Vite)

Opción A (build en el servidor):

```bash
npm ci
npm run build
```

Opción B (build local y subir artefactos):

1. Correr localmente `npm ci && npm run build`.
2. Subir al servidor el contenido generado en `public/build/`.

## 8) Optimización / cache de configuración

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Si estás cambiando `.env` en el servidor y algo no se refleja, limpiar caches:

```bash
php artisan optimize:clear
```

## 9) Configurar Nginx (ejemplo)

Crear un server block apuntando a `public/`.

Ejemplo (ajustar dominio y versión de PHP-FPM):

```nginx
server {
	server_name tu-dominio.com;
	root /var/www/app-control-panel/public;

	index index.php;

	location / {
		try_files $uri $uri/ /index.php?$query_string;
	}

	location ~ \.php$ {
		include snippets/fastcgi-php.conf;
		fastcgi_pass unix:/run/php/php8.1-fpm.sock;
	}

	location ~ /\.ht {
		deny all;
	}
}
```

Reiniciar servicios:

```bash
sudo nginx -t
sudo systemctl reload nginx
sudo systemctl restart php8.1-fpm
```

## 10) Configurar Apache (alternativa)

- Asegurarse de tener `mod_rewrite` activo.
- Configurar el VirtualHost con `DocumentRoot` a `public/`.

## 11) HTTPS (recomendado)

Si usás Nginx/Apache, podés emitir certificado con Let's Encrypt (Certbot). Luego actualizar:

- `APP_URL=https://tu-dominio.com`

## 12) Deploy de actualizaciones (checklist)

Cuando subas cambios al servidor:

```bash
php artisan down

git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force

npm ci
npm run build

php artisan optimize
php artisan up
```

## Troubleshooting rápido

- Error 500: revisar `storage/logs/laravel.log` y permisos de `storage/` y `bootstrap/cache/`.
- Imágenes no se ven: verificar `php artisan storage:link` y permisos en `storage/app/public`.
- Cambios en `.env` no impactan: correr `php artisan optimize:clear` y luego `php artisan config:cache`.

