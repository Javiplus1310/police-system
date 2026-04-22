<?php

declare(strict_types=1);

namespace Domain\Officer\ValueObjects;

final class Unit
{
    private const UNITS = [
        'CENTRAL'    => 'Unidad Central',
        'NORTE'      => 'Comisaría Norte',
        'SUR'        => 'Comisaría Sur',
        'ORIENTE'    => 'Comisaría Oriente',
        'PONIENTE'   => 'Comisaría Poniente',
        'TRANSITO'   => 'Unidad de Tránsito',
        'INVESTIGAC' => 'Departamento de Investigaciones',
        'ESPECIAL'   => 'Unidades Especiales',
        'K9'         => 'Unidad Canina',
        'CIBER'      => 'Unidad de Ciberdelitos',
    ];

    private function __construct(
        private readonly string $code,
    ) {}

    public static function fromCode(string $code): self
    {
        $code = strtoupper(trim($code));
        if (!array_key_exists($code, self::UNITS)) {
            throw new \InvalidArgumentException("Unidad inválida: '{$code}'");
        }
        return new self($code);
    }

    public function code(): string { return $this->code; }
    public function name(): string { return self::UNITS[$this->code]; }
    public function equals(self $other): bool { return $this->code === $other->code; }
    public static function allUnits(): array { return self::UNITS; }
    public function __toString(): string { return $this->code; }
}
