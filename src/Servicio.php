<?php
final class Servicio {
    public function __construct(private Repositorio $repo) {}

    public static function juntos(array $plano,int $cantidad): array {
        $grupo=[];
        $anterior=null;
        foreach($plano as $a){
            if(!$a->libre) { $grupo=[]; $anterior=null; continue; }
            if(!$anterior || $a->coche->id!==$anterior->coche->id ||
                $a->fila!==$anterior->fila || $a->numero!==$anterior->numero+1){
                $grupo=[];
            }
            $grupo[]=$a;
            if(count($grupo)===$cantidad) return $grupo;
            $anterior=$a;
        }
        throw new Aviso('No hay suficientes asientos juntos en la misma fila.',409);
    }

    public function procesar(array $u,array $p,bool $fallo=false): string {
        $r=$this->repo;
        return $r->transaccion(function() use($r,$u,$p,$fallo){
            $id=(int)($p['solicitud']??0);
            $version=(int)($p['version']??0);
            $accion=$p['accion']??'';
            $clave=$p['clave']??'';
            $motivo=trim($p['motivo']??'');
            $s=$r->consultar('SELECT s.*,l.sede FROM solicitudes s JOIN salidas l ON l.id=s.salida
                WHERE s.id=? FOR UPDATE',[$id])[0]??null;
            $autor=$s && $s['autor']==$u['id'];
            $revisar=in_array($accion,['Confirmar','Devolver'],true);
            if(!$s || $s['sede']!==$u['sede'] || ($revisar
                ? $autor || $u['rol']!=='Supervisor'
                : !$autor || $u['rol']!=='Operador' || !in_array($accion,['Corregir','Enviar'],true)))
                throw new Aviso('Tu cuenta no puede realizar esta operación.',403);
            if(!preg_match('/^[a-zA-Z0-9_-]{1,64}$/D',$clave)) throw new Aviso('Clave inválida.',400);
            $datos=json_encode([$id,$version,$accion,$motivo],JSON_THROW_ON_ERROR);
            $prev=$r->consultar('SELECT datos,resultado FROM historial WHERE cuenta=? AND clave=? FOR UPDATE',[$u['id'],$clave]);
            if($prev){
                if($prev[0]['datos']!==$datos) throw new Aviso('La clave ya se usó con otros datos.',409);
                return $prev[0]['resultado'];
            }
            $estado=['Confirmar'=>'Confirmada','Devolver'=>'Devuelta','Corregir'=>'Borrador','Enviar'=>'En revisión'][$accion];
            $esperado=$revisar?'En revisión':($accion==='Corregir'?'Devuelta':'Borrador');
            if($s['version']!=$version || $s['estado']!==$esperado)
                throw new Aviso('La solicitud cambió. Actualiza la página.',409);
            if(strlen($motivo)>180 || (in_array($accion,['Devolver','Corregir']) && $motivo===''))
                throw new Aviso('Escribe un motivo o una corrección breve.',422);
            $viajeros=$r->consultar('SELECT id FROM viajeros WHERE solicitud=? ORDER BY id FOR UPDATE',[$id]);
            $v=new VersionSolicitud($id,$version+1);
            if($accion==='Devolver'){
                $anteriores=$r->consultar('SELECT * FROM detalles WHERE solicitud=? AND version=? ORDER BY viajero',[$id,$version]);
                $texto='Devuelta · '.$motivo;
            } else {
                $grupo=self::juntos($r->plano($s['salida'],true),count($viajeros));
                foreach($viajeros as $i=>$persona) $v->agregar($persona['id'],$grupo[$i]);
                $texto=$estado.' · '.implode(', ',array_map(fn($a)=>$a->codigo(),$grupo)).' · fila '.$grupo[0]->fila;
            }
            $texto="#$id v{$v->version} · ".$texto;
            $r->consultar('UPDATE solicitudes SET estado=?,version=? WHERE id=?',[$estado,$v->version,$id]);
            if($fallo) throw new Aviso('Fallo simulado. Se revirtió la operación.',500);
            $r->consultar('INSERT INTO historial(solicitud,version,cuenta,accion,motivo,resultado,clave,datos)
                VALUES(?,?,?,?,?,?,?,?)',[$id,$v->version,$u['id'],$accion,$motivo,$texto,$clave,$datos]);
            $sql='INSERT INTO detalles VALUES(?,?,?,?,?)';
            foreach($anteriores??[] as $d) $r->consultar($sql,[$id,$v->version,$d['viajero'],$d['asiento'],$d['ubicacion']]);
            foreach($v->detalles() as $d){
                $a=$d->asiento;
                $r->consultar($sql,[$id,$v->version,$d->viajero,$a->id,$a->codigo().' · fila '.$a->fila]);
                if($accion==='Confirmar'){
                    $r->consultar('UPDATE asientos SET libre=0 WHERE id=?',[$a->id]);
                    $r->consultar('INSERT INTO reservas VALUES(?,?)',[$a->id,$d->viajero]);
                }
            }
            return $texto;
        });
    }
}
