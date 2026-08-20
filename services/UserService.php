<?php

namespace app\services;

use app\dto\CreateUserDto;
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
                'defaultPageSize' => 20,
                'pageSizeLimit' => [1, 100],
            ]
        ]);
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
}
