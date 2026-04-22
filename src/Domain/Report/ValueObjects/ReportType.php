<?php

declare(strict_types=1);

namespace Domain\Report\ValueObjects;

final class ReportType
{
    private const TYPES = [
        'incidente'    => 'Parte de Incidente',
        'patrullaje'   => 'Informe de Patrullaje',
        'detencion'    => 'Parte de Detención',
        'accidente'    => 'Parte de Accidente de Tránsito',
        'denuncia'     => 'Recepción de Denuncia',
        'operativo'    => 'Informe de Operativo',
        'estadistica'  => 'Reporte Estadístico',
        'interno'      => 'Memorando Interno',
    ];

    private function __construct(private readonly string $value) {}

    public static function fromString(string $value): self
    {
        if (!array_key_exists($value, self::TYPES)) {
            throw new \InvalidArgumentException("Tipo de reporte inválido: '{$value}'");
        }
        return new self($value);
    }

    public function value(): string { return $this->value; }
    public function label(): string { return self::TYPES[$this->value]; }
    public function equals(self $other): bool { return $this->value === $other->value; }
    public static function allTypes(): array { return self::TYPES; }
    public function __toString(): string { return $this->value; }
}
