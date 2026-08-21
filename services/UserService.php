<?php

namespace app\services;

use app\dto\CreateUserDto;
use app\dto\UpdateUserDto;
use app\exceptions\UserNotFoundException;
use app\models\User;
use app\repositories\UserRepositoryInterface;
use app\storage\ImageStorageInterface;
use yii\base\Security;
use yii\data\ActiveDataProvider;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly ImageStorageInterface $imageStorage,
        private readonly Security $security
    ) {
    }

    public function getAll(): ActiveDataProvider
    {
        return new ActiveDataProvider([
            'query' => $this->userRepository->getQuery(),
            'pagination' => [
                'defaultPageSize' => 10,
                'pageSizeLimit' => [1, 100],
            ]
        ]);
    }

    public function getById(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw new UserNotFoundException('Пользователь не найден.');
        }

        return $user;
    }

    public function create(CreateUserDto $dto): User
    {
        $user = new User();

        $user->name = $dto->name;
        $user->surname = $dto->surname;
        $user->password_hash = $this->security->generatePasswordHash($dto->password);

        $imagePath = null;
        try {
            if ($dto->image) {
                $imagePath = $this->imageStorage->save($dto->image);
                $user->image = $imagePath;
            }
            $this->userRepository->save($user);

            return $user;
        } catch (\Throwable $exception) {
            if ($imagePath !== null) {
                $this->imageStorage->delete($imagePath);
            }
            throw $exception;
        }
    }

    public function update(UpdateUserDto $dto): User
    {
        $user = $this->userRepository->findById($dto->id);

        if ($user === null) {
            throw new UserNotFoundException('Пользователь не найден.');
        }

        if ($dto->hasName && $dto->name !== null) {
            $user->name = $dto->name;
        }

        if ($dto->hasSurname) {
            $user->surname = $dto->surname;
        }

        if ($dto->hasPassword && $dto->password !== null) {
            $user->password_hash = $this->security->generatePasswordHash($dto->password);
        }

        $newImagePath = null;
        $oldImagePath = $user->image;
        try {
            if ($dto->image !== null) {
                $newImagePath = $this->imageStorage->save($dto->image);
                $user->image = $newImagePath;
            }
            $this->userRepository->save($user);

            if ($newImagePath !== null && $oldImagePath !== null) {
                $this->imageStorage->delete($oldImagePath);
            }

            return $user;
        } catch (\Throwable $exception) {
            if ($newImagePath !== null) {
                $this->imageStorage->delete($newImagePath);
            }
            throw $exception;
        }
    }

    public function delete(int $id): void
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw new UserNotFoundException('Пользователь не найден.');
        }

        $imagePath = $user->image;

        $this->userRepository->delete($user);

        if ($imagePath !== null) {
            $this->imageStorage->delete($imagePath);
        }
    }
}
