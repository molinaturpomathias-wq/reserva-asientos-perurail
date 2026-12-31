<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Vía Sur · Reservas</title><link rel="stylesheet" href="estilo.css">
<header><strong>◈ &nbsp; Vía Sur</strong> <span>RESERVAS DE TREN</span>
<?php if($u): ?><form method="post"><input type="hidden" name="token" value="<?=$token?>">
<?=h($u['nombre'].' · '.$u['rol'].' / '.$u['sede'])?> <button name="cuenta" value="0">Salir</button></form><?php endif?></header>
<main>
<?php if(!$u): ?>
<small>PERURAIL &nbsp; / &nbsp; SIMULACIÓN LOCAL</small><h1>¿Con qué cuenta vas a trabajar?</h1>
<p>Elige un perfil de prueba para gestionar las reservas o consultar los movimientos de tu sede.</p>
<form method="post" class="grid"><input type="hidden" name="token" value="<?=$token?>">
<?php foreach($cuentas as $c): ?><button class="perfil" name="cuenta" value="<?=$c['id']?>"><small><?=h($c['sede'])?></small><h2><?=h($c['nombre'])?> ↗</h2><?=h($c['rol'])?></button><?php endforeach?></form>
<?php elseif(isset($reporte)): ?>
<small>AUDITORÍA / <?=h($u['sede'])?></small><h1>Movimientos por fecha</h1>
<section><form>Desde <input type="date" name="desde" value="<?=$desde?>"> Hasta <input type="date" name="hasta" value="<?=$hasta?>"> <button>Consultar</button> <button name="csv">Descargar CSV</button></form>
<p>Cada versión cuenta como un movimiento. Los viajeros pueden aparecer en varias versiones.</p>
<?php $reporte->mostrar()?></section>
<?php elseif(!$s): ?><h1>No hay solicitudes para tu sede.</h1>
<?php else: ?>
<small>SEDE CENTRO &nbsp; / &nbsp; SALIDA 01 &nbsp; / &nbsp; VERSIÓN <?=$s['version']?></small>
<h1>Solicitud #101 <em><?=h($s['estado'])?></em></h1>
<p>Datos originales · <?=h($s['original'])?></p>
<?php if(isset($mensaje)): ?><section class="ok">HTTP 200 · <?=h($mensaje)?></section><?php endif?>
<div class="grid"><section><h2>Plano actual</h2><p>Verde claro · libre &nbsp; / &nbsp; Gris · ocupado</p>
<?php foreach($plano as $a): $f=$a->coche->letra.' · Fila '.$a->fila; if(($ultima??'')!==$f): $ultima=$f; ?>
<h3>Coche <?=h($f)?></h3><?php endif?><span class="asiento <?=$a->libre?'libre':''?>"><?=h($a->codigo())?></span>
<?php endforeach?></section>
<section><h2><?=$s['estado']==='Confirmada'?'Reserva confirmada':'Propuesta del grupo G3'?></h2>
<?php foreach($actual as $d): ?><p class="linea"><?=h($d['nombre'])?> <b><?=h($d['ubicacion'])?></b></p><?php endforeach?>
<?php $super=$u['rol']==='Supervisor' && $s['estado']==='En revisión';
if($super || ($u['id']==$s['autor'] && in_array($s['estado'],['Devuelta','Borrador']))): ?>
<form method="post"><input type="hidden" name="token" value="<?=$token?>"><input type="hidden" name="solicitud" value="101"><input type="hidden" name="version" value="<?=$s['version']?>">
<input type="hidden" name="clave" value="<?=bin2hex(random_bytes(12))?>">
<input name="motivo" maxlength="90" placeholder="Motivo de devolución o corrección">
<?php if($super): ?><button name="accion" value="Confirmar">Confirmar</button> <button class="gris" name="accion" value="Devolver">Devolver</button>
<details><summary>Prueba P05</summary><label><input type="checkbox" name="fallo"> Simular fallo tras la primera escritura</label></details>
<?php else: $accion=$s['estado']==='Devuelta'?'Corregir':'Enviar'; ?><button name="accion" value="<?=$accion?>"><?=$accion==='Corregir'?'Recalcular y guardar':'Enviar a revisión'?></button><?php endif?>
</form><?php endif?></section></div>
<section><h2>Historial</h2><?php foreach($historial as $mov): ?>
<details open><summary>v<?=$mov['version']?> · <?=h($mov['accion'].' · '.$mov['nombre'].' · '.$mov['fecha'])?></summary>
<p><?=h($mov['resultado'].' '.$mov['motivo'])?></p>
<?php foreach($porVersion[$mov['version']] as $d) echo h($d['nombre'].' → '.$d['ubicacion']).' &nbsp; ';?></details>
<?php endforeach?></section><?php endif?>
<footer>Taller de Programación Web · Caso 03 · Simulación académica de PeruRail</footer></main></html>
