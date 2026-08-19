<?php

namespace app\controllers;

use app\services\UserService;
use yii\base\Module;
use yii\data\ActiveDataProvider;
use yii\rest\Controller;

class UserController extends Controller
{
    public function __construct(
        string $id,
        Module $module,
        private readonly UserService $userService,
        array $config = []
    ) {
        parent::__construct($id, $module, $config);
    }
    public function actionIndex(): ActiveDataProvider
    {
        return $this->userService->getAll();
    }
}
