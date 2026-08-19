<?php

namespace app\repositories;

use app\models\User;
use yii\db\ActiveQuery;

class UserRepository implements UserRepositoryInterface
{
    public function getQuery(): ActiveQuery
    {
        return User::find();
    }

}
