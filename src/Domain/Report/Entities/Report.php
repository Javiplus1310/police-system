<?php

declare(strict_types=1);

namespace Domain\Report\Entities;

use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportType;
use Domain\Report\ValueObjects\ReportStatus;
use Domain\Report\Events\ReportCreated;
use Domain\Report\Events\ReportClosed;

/**
 * ENTIDAD: Report (Parte / Informe Policial)
 *
 * Representa un parte o informe oficial generado por la institución.
 */
final class Report
{
    private array $domainEvents = [];

    private function __construct(
        private readonly ReportId          $id,
        private readonly string            $officerId,
        private string                     $title,
        private string                     $description,
        private ReportType                 $type,
        private ReportStatus               $status,
        private readonly \DateTimeImmutable $createdAt,
        private ?\DateTimeImmutable         $closedAt = null,
        private ?string                     $closingNotes = null,
    ) {}

    public static function create(
        ReportId   $id,
        string     $officerId,
        string     $title,
        string     $description,
        ReportType $type,
    ): self {
        if (empty(trim($title))) {
            throw new \InvalidArgumentException('El título del reporte no puede estar vacío.');
        }

        $report = new self(
            id: $id,
            officerId: $officerId,
            title: trim($title),
            description: trim($description),
            type: $type,
            status: ReportStatus::pending(),
            createdAt: new \DateTimeImmutable(),
        );

        $report->recordEvent(new ReportCreated($id, $officerId, $title, $type));
        return $report;
    }

    public static function reconstitute(
        ReportId           $id,
        string             $officerId,
        string             $title,
        string             $description,
        ReportType         $type,
        ReportStatus       $status,
        \DateTimeImmutable $createdAt,
        ?\DateTimeImmutable $closedAt = null,
        ?string            $closingNotes = null,
    ): self {
        return new self($id, $officerId, $title, $description, $type, $status, $createdAt, $closedAt, $closingNotes);
    }

    // =========================================================
    // COMPORTAMIENTOS
    // =========================================================

    public function approve(): void
    {
        if (!$this->status->isPending()) {
            throw new \DomainException("Solo se pueden aprobar reportes en estado pendiente.");
        }
        $this->status = ReportStatus::approved();
    }

    public function reject(string $reason): void
    {
        if (!$this->status->isPending()) {
            throw new \DomainException("Solo se pueden rechazar reportes en estado pendiente.");
        }
        $this->status = ReportStatus::rejected();
        $this->closingNotes = $reason;
    }

    public function close(string $notes): void
    {
        if ($this->status->isClosed()) {
            throw new \DomainException("El reporte ya está cerrado.");
        }
        $this->status = ReportStatus::closed();
        $this->closedAt = new \DateTimeImmutable();
        $this->closingNotes = $notes;
        $this->recordEvent(new ReportClosed($this->id, $this->closedAt));
    }

    // =========================================================
    // GETTERS
    // =========================================================

    public function id(): ReportId { return $this->id; }
    public function officerId(): string { return $this->officerId; }
    public function title(): string { return $this->title; }
    public function description(): string { return $this->description; }
    public function type(): ReportType { return $this->type; }
    public function status(): ReportStatus { return $this->status; }
    public function createdAt(): \DateTimeImmutable { return $this->createdAt; }
    public function closedAt(): ?\DateTimeImmutable { return $this->closedAt; }
    public function closingNotes(): ?string { return $this->closingNotes; }

    private function recordEvent(object $event): void { $this->domainEvents[] = $event; }

    public function pullDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }
}
