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
            if (!@mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new RuntimeException(sprintf(
                    'Не удалось создать каталог для изображений: %s',
                    $directory,
                ));
            }
        }

        if (!is_writable($directory)) {
            throw new RuntimeException(sprintf(
                'Каталог для изображений недоступен для записи: %s',
                $directory,
            ));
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
