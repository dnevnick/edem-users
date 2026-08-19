<?php

namespace app\repositories;

use app\models\User;

class UserRepository implements UserRepositoryInterface
{
    public function findAll(): array
    {
        return User::find()->all();
    }

}
