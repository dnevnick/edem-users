<?php

namespace app\storage;

use app\dto\UploadedImageDto;
use RuntimeException;
use Yii;

class LocalImageStorage implements ImageStorageInterface
{
    public function save(UploadedImageDto $uploadedImageDto): string
    {
        $directory = Yii::getAlias('@webroot/uploads/users');
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $uploadedImageDto->extension;

        $destination = $directory . '/' . $fileName;

        if (!copy($uploadedImageDto->tempPath, $destination)) {
            throw new RuntimeException('Не удалось сохранить изображение.');
        }

        return '/uploads/users/' . $fileName;
    }
    public function delete(string $path): void
    {
        $file = Yii::getAlias('@webroot') . $path;

        if (is_file($file)) {
            unlink($file);
        }
    }
}
