VICE CITY BARBER SHOP - SISTEMA WEB DE GESTIÓN DE RESERVAS

VERSIÓN 4 - MÁS ACOPLADA AL INFORME

Incluye:
- Base de datos corregida para implementación real.
- Registro de cliente.
- Login de cliente, administrador y barbero.
- Agendamiento de citas.
- Historial de cliente.
- Cancelación de citas por cliente con mínimo 2 horas de anticipación (RF11).
- Agenda real del barbero (RF15).
- Reportes básicos del administrador con JOIN y GROUP BY (RF17).
- CRUD básico de servicios en administración.
- CRUD básico de barberos en administración.
- Listado de reservas y barberos.

PASOS PARA USAR EN XAMPP:
1. Copia la carpeta "vcbs_codigo_v3" dentro de C:\xampp\htdocs\
2. Abre XAMPP y activa Apache y MySQL.
3. Entra a http://localhost/phpmyadmin
4. Importa la base de datos pegando el contenido de sql/schema.sql en SQL.
5. Abre http://localhost/vcbs_codigo_v3/

USUARIOS DE PRUEBA:
Cliente: cliente@test.com / 12345678
Administrador: admin@test.com / 12345678
Barbero: carlos@test.com / 12345678
Barbero: diego@test.com / 12345678

IMPORTANTE:
Si ya tenías una base de datos vcbs creada, este script la reinicia porque usa DROP TABLE.
