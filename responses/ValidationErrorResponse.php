<?php

namespace app\responses;

use yii\base\Model;

final class ValidationErrorResponse
{
    public static function fromModel(Model $model): array
    {
        return [
            'errors' => $model->getErrors(),
        ];
    }
}
