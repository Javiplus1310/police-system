<?php

declare(strict_types=1);

namespace Application\Report\DTOs;

use Domain\Report\Entities\Report;

final class ReportDTO
{
    public function __construct(
        public readonly string  $id,
        public readonly string  $officerId,
        public readonly string  $title,
        public readonly string  $description,
        public readonly string  $type,
        public readonly string  $typeLabel,
        public readonly string  $status,
        public readonly string  $createdAt,
        public readonly ?string $closedAt,
        public readonly ?string $closingNotes,
    ) {}

    public static function fromEntity(Report $report): self
    {
        return new self(
            id:           $report->id()->value(),
            officerId:    $report->officerId(),
            title:        $report->title(),
            description:  $report->description(),
            type:         $report->type()->value(),
            typeLabel:    $report->type()->label(),
            status:       $report->status()->value(),
            createdAt:    $report->createdAt()->format('Y-m-d H:i:s'),
            closedAt:     $report->closedAt()?->format('Y-m-d H:i:s'),
            closingNotes: $report->closingNotes(),
        );
    }

    public function toArray(): array
    {
        return [
            'id'            => $this->id,
            'officer_id'    => $this->officerId,
            'title'         => $this->title,
            'description'   => $this->description,
            'type'          => $this->type,
            'type_label'    => $this->typeLabel,
            'status'        => $this->status,
            'created_at'    => $this->createdAt,
            'closed_at'     => $this->closedAt,
            'closing_notes' => $this->closingNotes,
        ];
    }
}
