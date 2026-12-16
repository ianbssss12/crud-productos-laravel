# CRUD de Productos con Laravel 13 sobre FlyEnv

Universidad Católica de Santiago de Guayaquil · Programación en Capas

Aplicación Laravel 13 con las cuatro operaciones CRUD (crear, listar, editar y eliminar) sobre MySQL para la entidad **Producto** (categoría, nombre, descripción, precio y stock), con validación en el servidor y código organizado en capas.

## Funcionalidades

- Listado paginado de productos con búsqueda por nombre.
- Formularios de alta y edición con validación y mensajes en español.
- Regla de negocio: no se puede eliminar un producto con stock.
- Relación entre productos y categorías (clave foránea con `restrictOnDelete`).
- Pruebas automáticas (`tests/Feature/ProductoCrudTest.php`).

## Mapa de capas

| Capa | Componente en Laravel | Ubicación |
|------|-----------------------|-----------|
| Presentación | Vistas Blade, rutas y Form Request | `resources/views`, `routes/web.php`, `app/Http/Requests` |
| Control | `ProductoController` | `app/Http/Controllers` |
| Lógica de negocio | `ProductoService` | `app/Services` |
| Acceso a datos / modelo | Modelos Eloquent y migraciones | `app/Models`, `database/migrations` |
| Base de datos | MySQL en FlyEnv | Módulo MySQL |

## Requisitos

- PHP 8.3 o superior (con `pdo_mysql`), Composer y MySQL (por ejemplo, con FlyEnv).

## Instalación

```bash
git clone https://github.com/zentar/crud-productos-laravel.git crud-productos
cd crud-productos
composer install
cp .env.example .env          # en Windows: copy .env.example .env
php artisan key:generate
```

Crea la base de datos:

```sql
CREATE DATABASE crud_productos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ajusta `DB_PASSWORD` (y `DB_PORT` si no es 3306) en `.env`, y luego:

```bash
php artisan migrate --seed    # crea las tablas y las 4 categorías
```

En FlyEnv, registra el sitio `crud-productos.test` con la carpeta raíz `.../crud-productos/public` y la plantilla de reescritura **Laravel**. También puedes usar `php artisan serve` y abrir http://127.0.0.1:8000 (en ese caso pon esa URL en `APP_URL`).

Para generar 25 productos de prueba:

```bash
php artisan tinker
>>> App\Models\Producto::factory()->count(25)->create();
```

## Pruebas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria (requiere la extensión `pdo_sqlite`). Si no la tienes, crea una base `crud_productos_test` en MySQL y en `phpunit.xml` cambia `DB_CONNECTION` a `mysql` y `DB_DATABASE` a esa base. Nunca ejecutes `RefreshDatabase` contra la base de trabajo.
