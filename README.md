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

## Permisos sobre alquileres (Guía 06)

| Acción | Administrador | Cajero | RF / RN |
|--------|---------------|--------|---------|
| Ver alquileres (listado y ficha) | De todas las canchas | Solo de su cancha | RF10, RN05 |
| Registrar y reprogramar | En canchas activas | Solo en su cancha | RF08, RF11, RN06–RN09 |
| Cobrar o cancelar | Sí | Solo de su cancha | RF09, RN10 |
| Consultar la agenda del día | Cualquier cancha | Solo la suya | RF12 |

## Reglas nuevas (Guía 06)

- **RN08:** un cliente no puede tener dos alquileres que se crucen.
- **RN09:** se alquila por horas completas, empezando entre 08:00 y 22:00 y terminando a más tardar a las 23:00.
- **RN10:** solo un alquiler pendiente se reprograma, cobra o cancela.
