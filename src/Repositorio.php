<?php
// R3. El servicio trabaja con este contrato. PDO se encarga de acceder a la base.
interface Repositorio {
    public function transaccion(callable $operacion): mixed;
    public function consultar(string $sql, array $args=[]): array;
    public function plano(int $salida, bool $bloquear=false): array;
}
final class RepositorioPDO implements Repositorio {
    public function __construct(private PDO $db) {}
    public function transaccion(callable $operacion): mixed {
        $this->db->beginTransaction();
        try {
            $respuesta=$operacion();
            $this->db->commit();
            return $respuesta;
        } catch(Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function consultar(string $sql, array $args=[]): array {
        $q=$this->db->prepare($sql);
        $q->execute($args);
        $rows=$q->columnCount() ? $q->fetchAll(PDO::FETCH_ASSOC) : [];
        $q->closeCursor();
        return $rows;
    }
    public function plano(int $salida, bool $bloquear=false): array {
        $sql='SELECT a.*,c.letra FROM coches c JOIN asientos a ON a.coche=c.id
              WHERE c.salida=? ORDER BY c.letra,a.fila,a.numero';
        $lista=[];
        foreach($this->consultar($sql.($bloquear?' FOR UPDATE':''),[$salida]) as $a){
            $c=$coches[$a['coche']] ??= new Coche($a['coche'],$a['letra']);
            $lista[]=new Asiento($c,$a['fila'],$a['numero'],$a['id'],$a['libre']);
        }
        return $lista;
    }
}
