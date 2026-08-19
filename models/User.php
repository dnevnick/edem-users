<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

class User extends ActiveRecord
{
    public function fields(): array
    {
        return [
            'id',
            'name',
            'surname',
            'image'
        ];
    }
}
