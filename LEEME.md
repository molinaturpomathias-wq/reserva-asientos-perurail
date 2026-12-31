# Vía Sur · Actividad 08, caso 03
Simulación académica de PeruRail para Mathias Molina. Proyecto local para PHP 8.1+, PDO MySQL, Composer 2 y MySQL 8 con InnoDB. Las cuentas son perfiles ficticios sin contraseña. Trabaja en localhost con Apache de Laragon. No publiques el sitio en Internet.

## Primera instalación
1. Extrae el ZIP en C:\laragon\www. Comprueba que exista C:\laragon\www\Caso03\composer.json.
2. Inicia Apache y MySQL. Abre la carpeta Caso03 en VS Code. En PowerShell, desde esa carpeta, ejecuta una línea a la vez.

```powershell
php -v
composer install
Copy-Item config\ejemplo.php config\local.php
mysql -u root -e "SHOW DATABASES LIKE 'tren03';"
```

Si aparece tren03, detente antes de instalar y comprueba su contenido. El reinicio elimina los datos de práctica de esa base. Si está libre, instala una sola vez.

```powershell
cmd /c "mysql -u root < sql\instalar.sql"
mysql -u root -e "USE tren03; SHOW TABLES;"
```

Si root tiene contraseña, agrega -p después de root y escríbela cuando se solicite. Modifica únicamente config/local.php con tus datos locales. En HeidiSQL también puedes ejecutar primero sql/01_esquema.sql y después sql/02_reiniciar.sql. Si falla el esquema, corrige el error antes de cargar datos.

3. Abre http://localhost/Caso03/public/ y elige Lucía. La primera captura útil es la solicitud 101 en revisión, versión 1, con el plano y los tres viajeros. Antes de confirmar, captura también las consultas de sql/03_verificar.sql en HeidiSQL.
4. Para practicar la devolución, escribe un motivo con Lucía, devuelve, sal y entra con Mathias. Escribe la corrección, recalcula y envía. Vuelve con Roy para confirmar. El caso arranca en revisión porque ya hay una propuesta del operador registrada.

## Perfiles de prueba
| Cuenta | Sede | Función |
|---|---|---|
| Mathias | Centro | Autor y operador |
| Lucía y Roy | Centro | Supervisión desde sesiones diferentes |
| Ana | Sur | Supervisión sin acceso a Centro |
| Carla | Centro | Auditoría y CSV |
| Luis | Sur | Auditoría de Sur |

## Reinicio para cada prueba
Cierra las sesiones y ejecuta desde Caso03 solo si quieres restaurar el ejemplo. Se pierden los avances de tren03.

```powershell
cmd /c "mysql -u root < sql\02_reiniciar.sql"
```

## Pruebas y entrega
Lee pruebas/GUIA.md. Los diagramas SVG se abren en el navegador y los PUML son editables. La aplicación funciona sin Python. El verificador opcional usa Python 3.10+ y la biblioteca estándar.

Guarda un commit real antes de probar. Comprueba que config/local.php, vendor y cualquier cookie o contraseña queden fuera de Git y de la entrega. Agrega evidencias.pdf con tus resultados, sube el repositorio y entrega Molina_Mathias_Actividad08_Caso03.zip junto al enlace Git. El informe incluido corresponde al entorno de verificación indicado en el PDF.
