<?php

namespace app\requests;

use yii\base\Model;

class CreateUserRequest extends Model
{
    public ?string $name = null;
    public ?string $surname = null;
    public ?string $password = null;

    public function rules(): array
    {
        return [
            [['name', 'password'], 'required', 'message' => 'Поле «{attribute}» обязательно для заполнения.'],
            [['name', 'surname', 'password'], 'string', 'message' => 'Поле «{attribute}» должно быть строкой.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'password' => 'Пароль',
        ];
    }
}
