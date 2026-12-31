# Evidencias de funcionamiento del sistema de reservas

**Actividad 08 – Caso 03**
**Estudiante:** Mathias Miguel Molina Turpo
**Curso:** Taller de Programación Web

Imagen 1 – Pantalla principal del sistema
Se muestra la pantalla de inicio del sistema de reservas, donde se puede seleccionar una cuenta de usuario según su rol y la sede a la que pertenece.


Imagen 2 – Revisión de la solicitud
Se observa la solicitud N.º 101 en estado de revisión, junto con la disponibilidad de los asientos y la propuesta de ubicación de los tres viajeros. El supervisor puede confirmar o devolver la solicitud.


Imagen 3 – Confirmación de la reserva en el coche B
El sistema confirma correctamente la reserva de los asientos B5, B6 y B7, debido a que son consecutivos y pertenecen a la misma fila. La solicitud cambia a la versión 2.


Imagen 4 – Asignación de asientos en el coche A
Después de liberar el asiento A6, el sistema vuelve a verificar la disponibilidad y asigna los asientos A4, A5 y A6, respetando el orden de prioridad establecido.


Imagen 5 – Validación de asientos consecutivos
Al modificar la fila del asiento B6, el sistema detecta que los pasajeros no pueden viajar juntos y rechaza la reserva mediante el código HTTP 409.


Imagen 6 – Restricción de acceso por sede
Se ingresa con la cuenta de Ana, supervisora de la sede Sur, y se comprueba que el sistema no muestra las solicitudes pertenecientes a la sede Centro.


Imagen 7 – Consulta y exportación de reportes
Se visualizan los movimientos registrados en la sede Centro mediante un filtro por fecha. El reporte muestra el envío y la confirmación de la solicitud, además de permitir la descarga de la información en formato CSV.