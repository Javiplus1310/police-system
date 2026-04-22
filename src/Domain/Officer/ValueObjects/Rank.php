<?php

declare(strict_types=1);

namespace Domain\Officer\ValueObjects;

/**
 * VALUE OBJECT: Rank (Grado/Rango policial)
 *
 * Incluye jerarquía para validar ascensos.
 */
final class Rank
{
    // Jerarquía policial de menor a mayor (basada en estructura latinoamericana)
    private const HIERARCHY = [
        'carabinero'          => ['level' => 1,  'label' => 'Carabinero'],
        'cabo_segundo'        => ['level' => 2,  'label' => 'Cabo Segundo'],
        'cabo_primero'        => ['level' => 3,  'label' => 'Cabo Primero'],
        'sargento_segundo'    => ['level' => 4,  'label' => 'Sargento Segundo'],
        'sargento_primero'    => ['level' => 5,  'label' => 'Sargento Primero'],
        'suboficial'          => ['level' => 6,  'label' => 'Suboficial'],
        'suboficial_mayor'    => ['level' => 7,  'label' => 'Suboficial Mayor'],
        'subteniente'         => ['level' => 8,  'label' => 'Subteniente'],
        'teniente'            => ['level' => 9,  'label' => 'Teniente'],
        'capitan'             => ['level' => 10, 'label' => 'Capitán'],
        'mayor'               => ['level' => 11, 'label' => 'Mayor'],
        'teniente_coronel'    => ['level' => 12, 'label' => 'Teniente Coronel'],
        'coronel'             => ['level' => 13, 'label' => 'Coronel'],
        'general_brigada'     => ['level' => 14, 'label' => 'General de Brigada'],
        'general_division'    => ['level' => 15, 'label' => 'General de División'],
        'general_director'    => ['level' => 16, 'label' => 'General Director'],
    ];

    private function __construct(private readonly string $value) {}

    public static function fromString(string $value): self
    {
        if (!array_key_exists($value, self::HIERARCHY)) {
            throw new \InvalidArgumentException("Rango inválido: '{$value}'");
        }
        return new self($value);
    }

    public function value(): string { return $this->value; }
    public function label(): string { return self::HIERARCHY[$this->value]['label']; }
    public function level(): int    { return self::HIERARCHY[$this->value]['level']; }

    public function isHigherThan(self $other): bool
    {
        return $this->level() > $other->level();
    }

    public function equals(self $other): bool { return $this->value === $other->value; }

    public static function allRanks(): array { return array_keys(self::HIERARCHY); }

    public function __toString(): string { return $this->value; }
}
