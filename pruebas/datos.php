<?php
if(PHP_SAPI!=='cli') exit;
$db=new PDO(...require(file_exists('config/local.php')?'config/local.php':'config/ejemplo.php'));
$db->exec("SET time_zone='-05:00'");
switch($argv[1]){
case 'reset': $db->exec(file_get_contents('sql/02_reiniciar.sql')); break;
case 'P02': $db->exec('UPDATE asientos SET libre=1 WHERE id=16');break;
case 'P03': $db->exec('UPDATE asientos SET fila=2 WHERE id=26');break;
case 'autor': $db->exec("UPDATE cuentas SET rol='Supervisor' WHERE id=1");break;
default:
    $datos=[];
    foreach(['solicitudes','asientos','reservas','historial','detalles'] as $tabla)
        $datos[$tabla]=$db->query("SELECT * FROM $tabla ORDER BY 1,2")->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($datos);
}
