SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS tren03 CHARACTER SET utf8mb4;
USE tren03;
SET default_storage_engine=InnoDB;
CREATE TABLE cuentas(id INT PRIMARY KEY, nombre VARCHAR(30), sede VARCHAR(20), rol VARCHAR(20));
CREATE TABLE salidas(id INT PRIMARY KEY, sede VARCHAR(20));
CREATE TABLE coches(id INT PRIMARY KEY, salida INT NOT NULL, letra CHAR(1), UNIQUE(salida,letra), FOREIGN KEY(salida) REFERENCES salidas(id));
CREATE TABLE asientos(id INT PRIMARY KEY, coche INT NOT NULL, fila INT NOT NULL, numero INT NOT NULL, libre BOOLEAN NOT NULL,
 UNIQUE(coche,fila,numero), FOREIGN KEY(coche) REFERENCES coches(id));
CREATE TABLE solicitudes(id INT PRIMARY KEY, salida INT NOT NULL, autor INT NOT NULL, version INT, estado VARCHAR(24), original VARCHAR(255),
 FOREIGN KEY(salida) REFERENCES salidas(id), FOREIGN KEY(autor) REFERENCES cuentas(id));
CREATE TABLE viajeros(id INT PRIMARY KEY, solicitud INT NOT NULL, nombre VARCHAR(30), FOREIGN KEY(solicitud) REFERENCES solicitudes(id));
CREATE TABLE historial(
 solicitud INT NOT NULL, version INT NOT NULL, cuenta INT NOT NULL, fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
 accion VARCHAR(25), motivo VARCHAR(180), resultado VARCHAR(255), clave VARBINARY(64), datos TEXT,
 PRIMARY KEY(solicitud,version), UNIQUE(cuenta,clave),
 FOREIGN KEY(solicitud) REFERENCES solicitudes(id), FOREIGN KEY(cuenta) REFERENCES cuentas(id));
CREATE TABLE detalles(
 solicitud INT NOT NULL, version INT NOT NULL, viajero INT NOT NULL, asiento INT NOT NULL, ubicacion VARCHAR(40),
 PRIMARY KEY(solicitud,version,viajero), UNIQUE(solicitud,version,asiento),
 FOREIGN KEY(solicitud,version) REFERENCES historial(solicitud,version) ON DELETE RESTRICT,
 FOREIGN KEY(viajero) REFERENCES viajeros(id), FOREIGN KEY(asiento) REFERENCES asientos(id));
CREATE TRIGGER detalle_fijo BEFORE UPDATE ON detalles FOR EACH ROW
 SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El detalle pertenece a una versión cerrada';
CREATE TABLE reservas(asiento INT PRIMARY KEY, viajero INT NOT NULL UNIQUE,
 FOREIGN KEY(asiento) REFERENCES asientos(id), FOREIGN KEY(viajero) REFERENCES viajeros(id));
CREATE PROCEDURE resumen(IN lugar VARCHAR(20),IN inicio DATE,IN fin DATE)
 SELECT h.solicitud,h.version,h.fecha,u.nombre,h.accion,h.motivo,h.resultado,
 (SELECT COUNT(*) FROM detalles d WHERE d.solicitud=h.solicitud AND d.version=h.version) AS viajeros
 FROM historial h JOIN cuentas u ON u.id=h.cuenta JOIN solicitudes s ON s.id=h.solicitud JOIN salidas l ON l.id=s.salida
 WHERE l.sede=lugar AND h.fecha>=inicio AND h.fecha<DATE_ADD(fin,INTERVAL 1 DAY)
 ORDER BY h.fecha,h.solicitud,h.version;
