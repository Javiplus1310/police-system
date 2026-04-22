<?php declare(strict_types=1);

namespace Application\User\Queries;

/** QUERY: Solicita un usuario por su ID */
final class GetUserByIdQuery
{
    public function __construct(public readonly string $userId) {}
}
