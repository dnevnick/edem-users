<?php

namespace app\repositories;

use yii\db\ActiveQuery;

interface UserRepositoryInterface
{
    public function getQuery(): ActiveQuery;
}
