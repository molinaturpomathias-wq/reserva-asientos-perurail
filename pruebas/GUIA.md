# Guía de pruebas y capturas

## Preparación
En una carpeta recién extraída, guarda la versión que vas a probar.

```powershell
git init
git add .
git status
git commit -m "Implementar la reserva de asientos contiguos y la revisión por sede"
git rev-parse --short HEAD
```

Apunta el identificador real. Para cada prueba restaura los datos, aplica la variante, anota tu predicción, ejecuta sql/03_verificar.sql en HeidiSQL y guarda P01_antes.png o su equivalente. Captura la respuesta y vuelve a ejecutar las mismas consultas para P01_despues.png. Divide las capturas si las letras quedan pequeñas. No incluyas contraseñas, cookies ni tokens.

## Recorrido
- P01. Entra como Lucía y confirma la versión 1. Espera versión 2 con Elena en B5, Diego en B6 y Sofía en B7. En A quedan libres 4, 5 y 7. Entra con Carla y compara el historial y el CSV con el filtro de hoy.
- P02. Tras reiniciar, ejecuta en tren03 UPDATE asientos SET libre=1 WHERE id=16; abre de nuevo el panel y confirma con Lucía. Se recalcula la propuesta. A4, A5 y A6 tienen prioridad sobre B. Espera versión 2.
- P03. Tras reiniciar, ejecuta UPDATE asientos SET fila=2 WHERE id=26; confirma con Lucía. Espera HTTP 409. Debe seguir la versión 1 sin reservas. El cambio de fila preparado antes de confirmar se conserva.
- P04. El verificador envía la confirmación como Ana y luego asigna temporalmente a Mathias el rol supervisor antes de iniciar otra sesión. Ambos reciben 403. Luis descarga un CSV de Sur sin la solicitud 101. Restaurar la semilla devuelve a Mathias su rol.
- P05. Lucía activa la casilla de fallo y confirma. Captura HTTP 500 y verifica con SQL que siguen la versión 1, un movimiento y cero reservas. El verificador permite repetir con la misma clave sin provocar el fallo. Debe dar P01.
- P06. El verificador repite la confirmación con la misma clave y los mismos datos. Compara el comprobante y los registros. Cambia el motivo sin cambiar la clave. Espera 409 y ninguna escritura adicional.
- P07. El verificador abre sesiones separadas de Lucía y Roy. Ambas envían la versión 1 con claves diferentes al mismo tiempo. Espera 200 y 409, tres reservas y dos movimientos en total, uno de envío y uno de confirmación. El total de viajeros por versión suma seis participaciones, correspondientes a tres personas en dos versiones. Con Carla captura la tabla y el CSV en la pausa final.

## Verificación opcional con pausas
Con Apache y MySQL activos, ejecuta desde Caso03 el siguiente comando. Borra y restaura las tablas del ejemplo en cada caso. En cada pausa ejecuta sql/03_verificar.sql en HeidiSQL. Captura la terminal con el código HTTP y el resultado. El script también comprueba el ciclo de devolución y termina en la versión 1.

```powershell
python pruebas/verificar.py --reiniciar --paso
```

Si usas otro puerto web, antes ajusta la dirección, por ejemplo $env:URL_TREN="http://127.0.0.1:8080/Caso03/public/". Para probar sin pausas omite --paso.

## Cuatro fichas para evidencias.pdf
En cada ficha pega el recorte del diagrama de clases, una captura de VS Code con ruta y números de línea, código marcado en ambos extremos, SQL aplicable y una ejecución real. Explica qué se perdería al quitar el vínculo.

- R1. Asociación. src/Modelo.php, líneas 2 a 15. Cada asiento apunta a un coche y un coche admite 0..* asientos. Ubica la clave foránea asientos.coche en sql/01_esquema.sql. Compara A5 y B5 en la consulta del plano. Un número por sí solo no identifica el coche, la fila ni la salida.
- R2. Composición. src/Modelo.php, líneas 17 a 30. VersionSolicitud crea sus detalles en agregar(). Muestra también la clave compuesta y el disparador detalle_fijo. Un detalle pertenece a una versión y no se reasigna. Al devolver se conserva el plano porque el asiento existe independientemente de la propuesta. Compruébalo con el ciclo de devolución.
- R3. Dependencia y realización. Captura src/Servicio.php, líneas 3 y 56, y src/Repositorio.php, interfaz e implements. El servicio pide el plano a través del contrato. Una prueba podría pasar un repositorio en memoria que devuelva B6 en otra fila. Relaciónalo con P03.
- R4. Herencia. Captura src/Reporte.php con abstract, extends, tabla() y ambas implementaciones de mostrar(). Compara las salidas de P07. El procedimiento consulta una fila por versión y cuenta los detalles por separado.

## Defensa
Antes del cambio del docente anota qué esperas y por qué. Señala src/Servicio.php, método juntos(), líneas 5 a 18. Compara el resultado con MySQL. Una alternativa sería elegir los tres primeros libres. Explica qué pasaría con A4, A5 y A7. Al confirmar se vuelve a leer la disponibilidad, el coche, la fila y la numeración bajo bloqueo, además del estado y versión de la solicitud.

Documenta el uso de IA con honestidad. Describe una sugerencia concreta, cómo la probaste y qué ajustaste realmente. Por ejemplo, comprueba si contar las filas de detalles daría el mismo total que contar versiones. No atribuyas a tu laptop pruebas realizadas en otro equipo.
