<?php declare(strict_types=1);

namespace Infrastructure\Services;

interface AuthServiceInterface
{
    public function verifyPassword(string $plainPassword, string $userId): bool;
    public function generateToken(string $userId): string;
    public function hashPassword(string $plainPassword): string;
}
