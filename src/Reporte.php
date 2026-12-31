<?php
// R4. La tabla se prepara una sola vez por reporte y cada formato decide cómo mostrarla.
abstract class Reporte {
    public function __construct(protected array $filas){}
    final public function tabla(): array {
        $tabla=[['Solicitud','Versión','Fecha','Cuenta','Acción','Motivo','Resultado','Viajeros']];
        foreach($this->filas as $fila) $tabla[]=array_values($fila);
        $total=array_sum(array_column($this->filas,'viajeros'));
        $tabla[]=['Total',count($this->filas),'','','','','Viajeros por versión',$total];
        return $tabla;
    }
    abstract public function mostrar(): void;
}
final class ReporteHTML extends Reporte {
    public function mostrar(): void {
        echo '<div class="scroll"><table>';
        foreach($this->tabla() as $fila){
            echo '<tr>';
            foreach($fila as $celda) echo '<td>'.h($celda).'</td>';
            echo '</tr>';
        }
        echo '</table></div>';
    }
}
final class ReporteCSV extends Reporte {
    public function mostrar(): void {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="resumen.csv"');
        $f=fopen('php://output','w');
        fwrite($f,"\xEF\xBB\xBF");
        foreach($this->tabla() as $fila){
            foreach($fila as &$valor) if(preg_match('/^\s*[=+@-]/',$valor)) $valor="'".$valor;
            unset($valor);
            fputcsv($f,$fila,';','"','');
        }
        fclose($f);
    }
}
