USE tren03;
SELECT s.version,s.estado,
 (SELECT COUNT(*) FROM historial WHERE solicitud=s.id) movimientos,
 (SELECT COUNT(*) FROM detalles WHERE solicitud=s.id) detalles,
 (SELECT COUNT(*) FROM reservas) reservas,
 (SELECT GROUP_CONCAT(CONCAT(c.letra,a.numero) ORDER BY r.viajero)
  FROM reservas r JOIN asientos a ON r.asiento=a.id JOIN coches c ON c.id=a.coche) plazas,
 (SELECT COUNT(*) FROM asientos WHERE coche=1 AND libre=1) libres_A,
 (SELECT fila FROM asientos WHERE id=26) fila_B6
FROM solicitudes s WHERE s.id=101;
