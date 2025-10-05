# Esquemas — Archivos personalizados para Laravel 12

Este paquete contiene únicamente los archivos **personalizados** (migraciones, modelos, seeders, controladores, vistas y rutas)
para el proyecto **Esquemas**. Debes colocarlos dentro de un proyecto Laravel 12 recién creado.

## Pasos

1. Crear proyecto Laravel (con Laragon o Composer):
```bash
cd C:\laragon\www
composer create-project laravel/laravel Esquemas
```

2. Copiar los archivos y carpetas de este paquete dentro de `C:\laragon\www\Esquemas`.
   Sobrescribe cuando se solicite.

3. Desde la carpeta del proyecto:
```bash
composer install
php artisan migrate --seed
php artisan serve
```

4. Abrir en el navegador:
- http://127.0.0.1:8000  → redirige a /posts
- http://127.0.0.1:8000/posts → vista Blade con posts
- http://127.0.0.1:8000/api/posts → API JSON

## Notas
- Las migraciones incluidas usan timestamps 2025_10_05_... para evitar conflictos; si tu proyecto ya tiene migraciones con las mismas tablas, ajusta o elimina las existentes.
- Si tu entorno usa una base de datos distinta (MySQL, SQLite), configura `.env` como corresponda.
