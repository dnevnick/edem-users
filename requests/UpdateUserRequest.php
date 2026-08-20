<?php

namespace app\requests;

use yii\base\Model;
use yii\web\UploadedFile;

class UpdateUserRequest extends Model
{
    public bool $hasName = false;
    public mixed $name = null;
    public mixed $surname = null;
    public bool $hasPassword = false;
    public mixed $password = null;
    public ?UploadedFile $image = null;

    public function rules(): array
    {
        return [
            [
                ['name', 'surname', 'password'],
                'string',
                'message' => 'Поле «{attribute}» должно быть строкой.'
            ],
            [
                ['image'],
                'image',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg, jpeg',
                'notImage' => 'Поле «{attribute}» должно содержать корректное изображение.',
                'wrongExtension' => 'Поле «{attribute}» должно содержать изображение формата JPG, JPEG или PNG.',
            ],
            [
                ['name'],
                'required',
                'when' => fn () => $this->hasName,
                'message' => 'Поле «{attribute}» обязательно для заполнения.',
            ],
            [
                ['password'],
                'required',
                'when' => fn () => $this->hasPassword,
                'message' => 'Поле «{attribute}» обязательно для заполнения.',
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'password' => 'Пароль',
            'image' => 'Изображение'
        ];
    }
}
