<?php

namespace app\services;

use app\repositories\UserRepositoryInterface;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {
    }

    public function getAll(): array
    {
        return $this->userRepository->findAll();
    }
}
