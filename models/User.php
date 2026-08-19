<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property string|null $surname
 * @property string $password_hash
 * @property string|null $image
 */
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
