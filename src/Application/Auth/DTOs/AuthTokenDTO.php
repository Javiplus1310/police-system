<?php

declare(strict_types=1);

namespace Application\Auth\DTOs;

use Application\User\DTOs\UserDTO;

final class AuthTokenDTO
{
    public function __construct(
        public readonly string  $accessToken,
        public readonly string  $tokenType,
        public readonly UserDTO $user,
    ) {}

    public function toArray(): array
    {
        return [
            'access_token' => $this->accessToken,
            'token_type'   => $this->tokenType,
            'user'         => $this->user->toArray(),
        ];
    }
}
