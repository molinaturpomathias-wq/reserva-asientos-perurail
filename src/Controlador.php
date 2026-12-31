<?php
$token=$_SESSION['token']??=bin2hex(random_bytes(20));
$post=$_SERVER['REQUEST_METHOD']==='POST';
if($post && !hash_equals($token,$_POST['token']??'')) throw new Aviso('Sesión inválida.',403);
if($post && isset($_POST['cuenta'])){
    session_regenerate_id(true);
    $_SESSION=['usuario'=>$r->consultar('SELECT * FROM cuentas WHERE id=?',[(int)$_POST['cuenta']])[0]??null];
    header('Location: ./',true,303);
    return;
}
$u=$_SESSION['usuario']??null;
if(!$u && ($post || isset($_GET['csv']))) throw new Aviso('Primero elige una cuenta.',403);
if(!$u) $cuentas=$r->consultar('SELECT * FROM cuentas ORDER BY id');
elseif($u['rol']==='Auditor'){
    if($post) throw new Aviso('Solo consulta.',403);
    $desde=$_GET['desde']??date('Y-m-d');
    $hasta=$_GET['hasta']??date('Y-m-d');
    foreach([$desde,$hasta] as $fecha)
        if((DateTime::createFromFormat('!Y-m-d',$fecha) ?: null)?->format('Y-m-d')!==$fecha || $desde>$hasta)
            throw new Aviso('Revisa el rango de fechas.',422);
    $filas=$r->consultar('CALL resumen(?,?,?)',[$u['sede'],$desde,$hasta]);
    if(isset($_GET['csv'])) { (new ReporteCSV($filas))->mostrar(); return; }
    $reporte=new ReporteHTML($filas);
} else {
    if(isset($_GET['csv'])) throw new Aviso('Solo auditoría puede descargar.',403);
    if($post) $mensaje=(new Servicio($r))->procesar($u,$_POST,isset($_POST['fallo']));
    $s=$r->consultar('SELECT s.* FROM solicitudes s JOIN salidas l ON l.id=s.salida
        WHERE s.id=101 AND l.sede=?',[$u['sede']])[0]??null;
    if($s){
        $plano=$r->plano($s['salida']);
        $historial=$r->consultar('SELECT h.*,u.nombre FROM historial h JOIN cuentas u ON u.id=h.cuenta
            WHERE h.solicitud=? ORDER BY version DESC',[$s['id']]);
        $detalles=$r->consultar('SELECT d.*,v.nombre FROM detalles d JOIN viajeros v ON v.id=d.viajero
            WHERE d.solicitud=? ORDER BY d.viajero',[$s['id']]);
        foreach($detalles as $d) $porVersion[$d['version']][]=$d;
        $actual=$porVersion[$s['version']];
    }
}
require '../vistas/panel.php';
