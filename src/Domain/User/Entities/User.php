<?php

declare(strict_types=1);

namespace Domain\User\Entities;

use Domain\User\ValueObjects\UserId;
use Domain\User\ValueObjects\Email;
use Domain\User\ValueObjects\BadgeNumber;
use Domain\User\ValueObjects\UserRole;
use Domain\User\Events\UserCreated;
use Domain\User\Events\UserDeactivated;

/**
 * ENTIDAD: User (Agente/Usuario del sistema policial)
 *
 * En DDD, una Entidad es un objeto con identidad única que persiste en el tiempo.
 * Esta clase NO depende de Laravel ni de base de datos — es pura lógica de negocio.
 */
final class User
{
    private array $domainEvents = [];

    private function __construct(
        private readonly UserId      $id,
        private readonly Email       $email,
        private readonly BadgeNumber $badgeNumber,
        private string               $fullName,
        private UserRole             $role,
        private bool                 $isActive,
        private readonly \DateTimeImmutable $createdAt,
    ) {}

    /**
     * Factory Method: única forma válida de crear un usuario nuevo.
     * Aplica todas las reglas del negocio al momento de creación.
     */
    public static function create(
        UserId      $id,
        Email       $email,
        BadgeNumber $badgeNumber,
        string      $fullName,
        UserRole    $role,
    ): self {
        $user = new self(
            id: $id,
            email: $email,
            badgeNumber: $badgeNumber,
            fullName: $fullName,
            role: $role,
            isActive: true,
            createdAt: new \DateTimeImmutable(),
        );

        // Registrar evento de dominio (para notificaciones, logs, etc.)
        $user->recordEvent(new UserCreated($id, $email, $badgeNumber, $fullName, $role));

        return $user;
    }

    /**
     * Reconstituir desde persistencia (base de datos).
     * No dispara eventos ya que el usuario ya existe.
     */
    public static function reconstitute(
        UserId             $id,
        Email              $email,
        BadgeNumber        $badgeNumber,
        string             $fullName,
        UserRole           $role,
        bool               $isActive,
        \DateTimeImmutable $createdAt,
    ): self {
        return new self($id, $email, $badgeNumber, $fullName, $role, $isActive, $createdAt);
    }

    // =========================================================
    // COMPORTAMIENTOS DEL DOMINIO (business rules)
    // =========================================================

    public function changeRole(UserRole $newRole): void
    {
        if ($this->role->equals($newRole)) {
            return;
        }
        $this->role = $newRole;
    }

    public function deactivate(): void
    {
        if (!$this->isActive) {
            throw new \Domain\User\Exceptions\UserAlreadyInactiveException(
                "El usuario {$this->badgeNumber->value()} ya está desactivado."
            );
        }
        $this->isActive = false;
        $this->recordEvent(new UserDeactivated($this->id));
    }

    public function updateFullName(string $newName): void
    {
        if (empty(trim($newName))) {
            throw new \InvalidArgumentException('El nombre completo no puede estar vacío.');
        }
        $this->fullName = $newName;
    }

    public function isAdmin(): bool
    {
        return $this->role->equals(UserRole::admin());
    }

    public function isSupervisor(): bool
    {
        return $this->role->equals(UserRole::supervisor());
    }

    // =========================================================
    // GETTERS (read-only access)
    // =========================================================

    public function id(): UserId { return $this->id; }
    public function email(): Email { return $this->email; }
    public function badgeNumber(): BadgeNumber { return $this->badgeNumber; }
    public function fullName(): string { return $this->fullName; }
    public function role(): UserRole { return $this->role; }
    public function isActive(): bool { return $this->isActive; }
    public function createdAt(): \DateTimeImmutable { return $this->createdAt; }

    // =========================================================
    // EVENTOS DE DOMINIO
    // =========================================================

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
