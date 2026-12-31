<?php
if(!in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1','::ffff:127.0.0.1'])) {http_response_code(403);exit;}
date_default_timezone_set('America/Lima');
session_name('TREN03');
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict']);
header('Cache-Control: no-store');
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
if(!file_exists('../vendor/autoload.php')) exit('Ejecuta composer install desde Caso03.');
require '../vendor/autoload.php';
try{
    $db=new PDO(...require (file_exists('../config/local.php')?'../config/local.php':'../config/ejemplo.php'));
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    $db->exec("SET time_zone='-05:00'");
    $r=new RepositorioPDO($db);
    require '../src/Controlador.php';
} catch(Throwable $e){
    http_response_code($e instanceof Aviso?$e->getCode():500);
    $msg=$e instanceof Aviso?$e->getMessage():'Revisa MySQL, la instalación y config/local.php.';
    if(!($e instanceof Aviso)) error_log($e->getMessage());
    echo '<meta charset="utf-8"><link rel="stylesheet" href="estilo.css"><main><section><b>HTTP '.http_response_code().'</b><h2>'.h($msg).'</h2><a href="./">Volver al panel</a></section></main>';
}
