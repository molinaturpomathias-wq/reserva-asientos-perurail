<?php
// R1. Un coche admite varios asientos.
final class Coche {
    public function __construct(public readonly int $id, public readonly string $letra) {}
}
final class Asiento {
    public function __construct(
        public readonly Coche $coche,
        public int $fila, public int $numero,
        public int $id, public bool $libre
    ) {}
    public function codigo(): string {
        return $this->coche->letra . $this->numero;
    }
}

// R2. Cada versión crea y conserva sus propios detalles.
final class Detalle {
    public function __construct(
        public readonly int $viajero, public readonly Asiento $asiento
    ) {}
}
final class VersionSolicitud {
    private array $detalles = [];
    public function __construct(public readonly int $solicitud, public readonly int $version) {}
    public function agregar(int $persona, Asiento $asiento): void {
        $this->detalles[] = new Detalle($persona, $asiento);
    }
    public function detalles(): array { return $this->detalles; }
}
final class Aviso extends RuntimeException {}
