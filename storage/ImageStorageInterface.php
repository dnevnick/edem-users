<?php

namespace app\storage;

use app\dto\UploadedImageDto;

interface ImageStorageInterface
{
    public function save(UploadedImageDto $uploadedImageDto): string;

    public function delete(string $path): void;
}
