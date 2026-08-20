<?php

use app\repositories\UserRepository;
use app\repositories\UserRepositoryInterface;
use app\storage\ImageStorageInterface;
use app\storage\LocalImageStorage;

return [
    UserRepositoryInterface::class => [
        'class' => UserRepository::class,
    ],
    ImageStorageInterface::class => [
        'class' => LocalImageStorage::class,
    ],
];
