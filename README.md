# TechStore S.A.C. - Sistema de Gestion de Inventario

Evaluacion Integral - Programacion Web Basica (ISIL, 2026-10)
Estudiante: Dereck Ramos Maqque

Aplicacion web en **Laravel 12 + MySQL** con:
- Autenticacion manual (registro, login, logout) con `Auth::attempt` y `Hash::make`
- Rutas protegidas con el middleware `auth`
- CRUD completo de productos (`ProductoController` de recursos)
- Validaciones en el servidor y vistas Blade con Bootstrap 5

## Instalacion
```
composer install
copy .env.example .env
php artisan key:generate
# configurar DB_ en .env (DB_CONNECTION=mysql, DB_DATABASE=techstore_db)
php artisan migrate:fresh --seed
php artisan serve
```
Usuario de prueba: admin@techstore.com / admin12345

Script SQL exportado: `database/techstore_db.sql`
