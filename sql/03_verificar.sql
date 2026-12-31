USE tren03;
SELECT id,estado,version,autor FROM solicitudes;
SELECT c.letra,a.fila,a.numero,a.libre,v.nombre
FROM asientos a JOIN coches c ON a.coche=c.id
LEFT JOIN reservas r ON r.asiento=a.id LEFT JOIN viajeros v ON v.id=r.viajero
ORDER BY c.letra,a.fila,a.numero;
SELECT h.version,h.accion,h.cuenta,h.resultado,h.fecha,COUNT(d.viajero) AS detalles
FROM historial h LEFT JOIN detalles d ON d.solicitud=h.solicitud AND d.version=h.version
GROUP BY h.solicitud,h.version,h.accion,h.cuenta,h.resultado,h.fecha;
SELECT COUNT(*) AS reservas FROM reservas;
