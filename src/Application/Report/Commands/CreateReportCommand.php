<?php declare(strict_types=1);

namespace Application\Report\Commands;

final class CreateReportCommand
{
    public function __construct(
        public readonly string $officerId,
        public readonly string $title,
        public readonly string $description,
        public readonly string $type,
    ) {}
}
