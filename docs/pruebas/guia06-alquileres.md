# Pruebas del módulo Alquileres (Guía 06 adaptada)

Fecha: 09/12/2026 · Responsable: Carlos Marcial Olivera Palomino

Resultado de `php artisan test`: **27 passed** (2 de ExampleTest, 13 de PermisosTest y 12 de AlquileresTest).

Los casos marcados «OK (automática)» están cubiertos por una prueba automática que pasa.
Los marcados «Pendiente» se prueban a mano en el navegador (parte de `php artisan migrate:fresh --seed`,
fechas a más de 5 días y una ventana de incógnito para alternar cuentas).

| Caso | Acción | Resultado | Observación |
|------|--------|-----------|-------------|
| CP01 | Admin: «Alquileres de hoy» | Pendiente | |
| CP02 | Filtrar por estado y cancha | OK (automática) | `test_filtra_por_estado`; falta revisar «Cobrado» a mano |
| CP03 | Buscar por apellido o DNI | Pendiente | |
| CP04 | Cajero 1: /alquileres?cancha=2 | OK (automática) | `test_cajero_solo_lista_alquileres_de_su_cancha` |
| CP05 | Guardar el formulario vacío | Pendiente | |
| CP06 | Fecha de ayer | OK (automática) | `test_no_se_alquila_una_hora_que_ya_paso` |
| CP07 | F12: hora 10:30 | OK (automática) | `test_hora_fuera_de_la_lista_es_rechazada` |
| CP08 | F12: Cancha 5 (inactiva) | OK (automática) | `test_cancha_inactiva_no_recibe_alquileres` |
| CP09 | 21:00 por 3 horas | OK (automática) | `test_no_termina_despues_del_cierre` |
| CP10 | Alquiler válido de 2 horas | OK (automática) | `test_09_no_se_alquila_un_horario_ocupado` (total 100) |
| CP11 | Misma cancha, hora que se cruza | OK (automática) | `test_09_no_se_alquila_un_horario_ocupado` |
| CP12 | Mismo cliente, otra cancha, misma hora | OK (automática) | `test_cliente_no_puede_estar_en_dos_canchas_a_la_vez` |
| CP13 | Misma cancha, hora contigua | OK (automática) | `test_09_no_se_alquila_un_horario_ocupado` |
| CP14 | Cancelar y volver a alquilar esa hora | OK (automática) | `test_cancelar_libera_el_horario` |
| CP15 | Reprogramar sin cambios | OK (automática) | `test_reprogramar_sin_cambios_no_se_cruza_consigo_mismo` |
| CP16 | Reprogramar a más horas | OK (automática) | mismo test: total S/ 100 |
| CP17 | Cobrar y luego abrir /edit | OK (automática) | `test_un_alquiler_pagado_no_se_reprograma` |
| CP18 | Cajero 1: /alquileres/ID/edit de Cancha 2 | OK (automática) | `test_cajero_no_reprograma_alquileres_de_otra_cancha` |
| CP19 | Cajero 1: /agenda?cancha=2 | OK (automática) | `test_agenda_del_cajero_ignora_otra_cancha` |
| CP20 | Agenda con un alquiler de 3 horas | OK (automática) | `test_agenda_marca_todas_las_horas_de_un_alquiler_largo` |
| CP21 | «Alquilar» desde una hora libre | Pendiente | |
