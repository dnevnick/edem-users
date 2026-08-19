<?php

namespace app\services;

use app\repositories\UserRepositoryInterface;
use yii\data\ActiveDataProvider;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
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
}
