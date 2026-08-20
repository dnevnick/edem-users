<?php

namespace app\repositories;

use app\models\User;
use yii\db\ActiveQuery;

interface UserRepositoryInterface
{
    public function getQuery(): ActiveQuery;

    public function findById(int $id): ?User;

    public function save(User $user): void;

    public function delete(User $user): void;
}
