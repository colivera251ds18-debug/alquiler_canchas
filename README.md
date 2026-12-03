# Sistema de gestión de alquiler de canchas

Aplicación interna para administradores y cajeros. Laravel y PostgreSQL.

## Instalación

1. Clonar el repositorio y entrar a su carpeta.
2. Ejecutar `composer install`.
3. Ejecutar `copy .env.example .env` y completar `DB_PASSWORD`.
4. Ejecutar `php artisan key:generate`.
5. Crear la base de datos `alquiler_canchas` en PostgreSQL.
6. Ejecutar `php artisan migrate --seed`.
7. Ejecutar `php artisan serve`.

## Cuentas de prueba (contraseña: password)

- admin@canchas.test: administrador
- cajero1@canchas.test: cajero de Cancha 1
- cajero2@canchas.test: cajero de Cancha 2

## Pruebas automáticas

Las pruebas usan una base aparte, `alquiler_canchas_test`, para no borrar los
datos de desarrollo. Créala en PostgreSQL y ejecuta `php artisan test`.
