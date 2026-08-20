<?php

namespace app\dto;

readonly class CreateUserDto
{
    public function __construct(
        public string  $name,
        public ?string $surname,
        public string  $password,
        public ?UploadedImageDto $image = null,
    ) {
    }
}
