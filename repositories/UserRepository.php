<?php

namespace app\repositories;

use app\models\User;
use RuntimeException;
use yii\db\ActiveQuery;
use yii\db\Exception;

class UserRepository implements UserRepositoryInterface
{
    public function getQuery(): ActiveQuery
    {
        return User::find()->orderBy(['id' => SORT_DESC]);
    }

    public function findById(int $id): ?User
    {
        return User::findOne($id);
    }

    /**
     * @throws Exception
     */
    public function save(User $user): void
    {
        if ($user->save(false) === false) {
            throw new RuntimeException('Не удалось сохранить пользователя.');
        }
    }

    public function delete(User $user): void
    {
        if ($user->delete() === false) {
            throw new RuntimeException('Не удалось удалить пользователя.');
        }
    }
}
