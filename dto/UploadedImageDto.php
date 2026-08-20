<?php

namespace app\dto;

readonly class UploadedImageDto
{
    public function __construct(
        public string $tempPath,
        public string $originalName,
        public string $extension,
    ) {
    }
}
