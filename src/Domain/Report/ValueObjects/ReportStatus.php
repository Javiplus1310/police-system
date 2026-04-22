<?php

declare(strict_types=1);

namespace Domain\Report\ValueObjects;

final class ReportStatus
{
    private const STATUSES = ['pending', 'approved', 'rejected', 'closed'];

    private function __construct(private readonly string $value) {}

    public static function pending(): self  { return new self('pending'); }
    public static function approved(): self { return new self('approved'); }
    public static function rejected(): self { return new self('rejected'); }
    public static function closed(): self   { return new self('closed'); }

    public static function fromString(string $value): self
    {
        if (!in_array($value, self::STATUSES, true)) {
            throw new \InvalidArgumentException("Estado inválido: '{$value}'");
        }
        return new self($value);
    }

    public function value(): string  { return $this->value; }
    public function isPending(): bool  { return $this->value === 'pending'; }
    public function isApproved(): bool { return $this->value === 'approved'; }
    public function isRejected(): bool { return $this->value === 'rejected'; }
    public function isClosed(): bool   { return $this->value === 'closed'; }
    public function equals(self $other): bool { return $this->value === $other->value; }
    public function __toString(): string { return $this->value; }
}
