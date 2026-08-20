<?php

namespace app\dto;

readonly class UpdateUserDto
{
    public function __construct(
        public int $id,
        public bool $hasName,
        public ?string $name,
        public bool $hasSurname,
        public ?string $surname,
        public bool $hasPassword,
        public ?string $password,
        public ?UploadedImageDto $image
    ) {
    }
}
