<?php

namespace app\requests;

use yii\base\Model;
use yii\web\UploadedFile;

class CreateUserRequest extends Model
{
    public ?string $name = null;
    public ?string $surname = null;
    public ?string $password = null;
    public ?UploadedFile $image = null;


    public function rules(): array
    {
        return [
            [
                ['name', 'password'],
                'required',
                'message' => 'Поле «{attribute}» обязательно для заполнения.'
            ],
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
