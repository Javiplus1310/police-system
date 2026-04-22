<?php

declare(strict_types=1);

namespace Domain\Officer\Entities;

use Domain\Officer\ValueObjects\OfficerId;
use Domain\Officer\ValueObjects\Rank;
use Domain\Officer\ValueObjects\Unit;
use Domain\Officer\Events\OfficerAssignedToUnit;

/**
 * ENTIDAD: Officer (Oficial Policial)
 *
 * Representa a un oficial dentro de la institución con su rango y unidad.
 * Puede ser diferente al "User" del sistema — un oficial tiene datos
 * institucionales adicionales (rango, unidad, historial de asignaciones).
 */
final class Officer
{
    private array $domainEvents = [];

    private function __construct(
        private readonly OfficerId         $id,
        private readonly string            $userId,    // Referencia al User del sistema
        private string                     $fullName,
        private Rank                       $rank,
        private Unit                       $unit,
        private bool                       $isActive,
        private readonly \DateTimeImmutable $joinedAt,
    ) {}

    public static function create(
        OfficerId $id,
        string    $userId,
        string    $fullName,
        Rank      $rank,
        Unit      $unit,
    ): self {
        $officer = new self(
            id: $id,
            userId: $userId,
            fullName: $fullName,
            rank: $rank,
            unit: $unit,
            isActive: true,
            joinedAt: new \DateTimeImmutable(),
        );

        return $officer;
    }

    public static function reconstitute(
        OfficerId          $id,
        string             $userId,
        string             $fullName,
        Rank               $rank,
        Unit               $unit,
        bool               $isActive,
        \DateTimeImmutable $joinedAt,
    ): self {
        return new self($id, $userId, $fullName, $rank, $unit, $isActive, $joinedAt);
    }

    // =========================================================
    // COMPORTAMIENTOS
    // =========================================================

    public function assignToUnit(Unit $newUnit): void
    {
        if ($this->unit->equals($newUnit)) {
            return;
        }
        $previousUnit = $this->unit;
        $this->unit = $newUnit;
        $this->recordEvent(new OfficerAssignedToUnit($this->id, $previousUnit, $newUnit));
    }

    public function promote(Rank $newRank): void
    {
        if (!$newRank->isHigherThan($this->rank)) {
            throw new \DomainException(
                "No se puede promover a un rango igual o inferior al actual ({$this->rank->label()})."
            );
        }
        $this->rank = $newRank;
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }

    // =========================================================
    // GETTERS
    // =========================================================

    public function id(): OfficerId { return $this->id; }
    public function userId(): string { return $this->userId; }
    public function fullName(): string { return $this->fullName; }
    public function rank(): Rank { return $this->rank; }
    public function unit(): Unit { return $this->unit; }
    public function isActive(): bool { return $this->isActive; }
    public function joinedAt(): \DateTimeImmutable { return $this->joinedAt; }

    private function recordEvent(object $event): void
    {
        $this->domainEvents[] = $event;
    }

    public function pullDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }
}
