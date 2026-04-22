<?php

declare(strict_types=1);

namespace Domain\User\ValueObjects;

/**
 * VALUE OBJECT: BadgeNumber (Número de Placa/Carné)
 *
 * Encapsula la regla de negocio: el número de placa policial
 * debe tener un formato específico (ej: POL-00123).
 */
final class BadgeNumber
{
    private readonly string $value;

    private function __construct(string $value)
    {
        $normalized = strtoupper(trim($value));

        if (!preg_match('/^POL-\d{5}$/', $normalized)) {
            throw new \InvalidArgumentException(
                "Número de placa inválido: '{$value}'. Formato requerido: POL-XXXXX (ej: POL-00123)"
            );
        }

        $this->value = $normalized;
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public static function generate(int $sequential): self
    {
        return new self(sprintf('POL-%05d', $sequential));
    }

    public function value(): string { return $this->value; }

    public function numericPart(): int
    {
        return (int) substr($this->value, 4);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string { return $this->value; }
}
