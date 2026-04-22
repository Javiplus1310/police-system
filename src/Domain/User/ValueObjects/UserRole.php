<?php

declare(strict_types=1);

namespace Domain\User\ValueObjects;

/**
 * VALUE OBJECT: UserRole
 *
 * Roles dentro del sistema policial.
 * Al usar un Value Object en lugar de un string simple,
 * garantizamos que solo existan roles válidos definidos en el dominio.
 */
final class UserRole
{
    private const ROLES = [
        'admin'       => 'Administrador',
        'supervisor'  => 'Supervisor',
        'officer'     => 'Oficial',
        'analyst'     => 'Analista',
        'operator'    => 'Operador',
    ];

    private function __construct(private readonly string $value) {}

    // Factory Methods — única forma de crear roles válidos
    public static function admin(): self      { return new self('admin'); }
    public static function supervisor(): self { return new self('supervisor'); }
    public static function officer(): self    { return new self('officer'); }
    public static function analyst(): self    { return new self('analyst'); }
    public static function operator(): self   { return new self('operator'); }

    public static function fromString(string $value): self
    {
        if (!array_key_exists($value, self::ROLES)) {
            throw new \InvalidArgumentException(
                "Rol inválido: '{$value}'. Roles permitidos: " . implode(', ', array_keys(self::ROLES))
            );
        }
        return new self($value);
    }

    public function value(): string { return $this->value; }

    public function label(): string { return self::ROLES[$this->value]; }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public static function allRoles(): array { return array_keys(self::ROLES); }

    public function __toString(): string { return $this->value; }
}
