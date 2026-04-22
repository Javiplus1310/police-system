<?php

declare(strict_types=1);

namespace Application\User\DTOs;

use Domain\User\Entities\User;

/**
 * DTO: UserDTO (Data Transfer Object)
 *
 * Los DTOs son objetos simples que transportan datos entre capas.
 * Protegen el Dominio de ser expuesto directamente al exterior.
 * Son serializables a JSON para la API.
 */
final class UserDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $email,
        public readonly string $badgeNumber,
        public readonly string $fullName,
        public readonly string $role,
        public readonly string $roleLabel,
        public readonly bool   $isActive,
        public readonly string $createdAt,
    ) {}

    public static function fromEntity(User $user): self
    {
        return new self(
            id:          $user->id()->value(),
            email:       $user->email()->value(),
            badgeNumber: $user->badgeNumber()->value(),
            fullName:    $user->fullName(),
            role:        $user->role()->value(),
            roleLabel:   $user->role()->label(),
            isActive:    $user->isActive(),
            createdAt:   $user->createdAt()->format('Y-m-d H:i:s'),
        );
    }

    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'email'        => $this->email,
            'badge_number' => $this->badgeNumber,
            'full_name'    => $this->fullName,
            'role'         => $this->role,
            'role_label'   => $this->roleLabel,
            'is_active'    => $this->isActive,
            'created_at'   => $this->createdAt,
        ];
    }
}
