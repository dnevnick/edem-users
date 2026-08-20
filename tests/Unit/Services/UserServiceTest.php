<?php

namespace app\tests\Unit\Services;

use app\dto\CreateUserDto;
use app\dto\UploadedImageDto;
use app\repositories\UserRepositoryInterface;
use app\services\UserService;
use app\storage\ImageStorageInterface;
use RuntimeException;
use PHPUnit\Framework\TestCase;
use yii\base\Security;

class UserServiceTest extends TestCase
{
    public function testDeleteImageWhenUserSaveFails(): void
    {
        $repository = $this->createMock(UserRepositoryInterface::class);
        $imageStorage = $this->createMock(ImageStorageInterface::class);
        $security = new Security();

        $imageDto = new UploadedImageDto(
            tempPath: '/tmp/test.png',
            originalName: 'test.png',
            extension: 'png'
        );

        $userDto = new CreateUserDto(
            name: 'Ostap',
            surname: 'Bender',
            password: 'TheIceHasBroken',
            image: $imageDto,
        );

        $imageStorage
            ->expects($this->once())
            ->method('save')
            ->with($imageDto)
            ->willReturn('/uploads/users/test.png');

        $repository
            ->expects($this->once())
            ->method('save')
            ->willThrowException(new RuntimeException('DB error'));

        $imageStorage
            ->expects($this->once())
            ->method('delete')
            ->with('/uploads/users/test.png');

        $service = new UserService($repository, $imageStorage, $security);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('DB error');

        $service->create($userDto);
    }
}
