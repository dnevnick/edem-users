<?php

namespace app\controllers;

use app\models\User;
use yii\rest\Controller;

class UserController extends Controller
{
    public function actionIndex(): array
    {
        return User::find()->all();
    }
}
