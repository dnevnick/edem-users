<?php

namespace app\controllers;

use app\components\HttpStatus;
use app\dto\CreateUserDto;
use app\dto\UploadedImageDto;
use app\models\User;
use app\requests\CreateUserRequest;
use app\responses\ValidationErrorResponse;
use app\services\UserService;
use yii\base\Module;
use yii\data\ActiveDataProvider;
use yii\rest\Controller;
use yii\web\UploadedFile;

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

    public function actionCreate(): User | array
    {
        $createUserRequest = new CreateUserRequest();
        $createUserRequest->load($this->request->bodyParams, '');
        $createUserRequest->image = UploadedFile::getInstanceByName('image');

        if (!$createUserRequest->validate()) {
            $this->response->statusCode = HttpStatus::UNPROCESSABLE_ENTITY;

            return ValidationErrorResponse::fromModel($createUserRequest);
        }

        $createUserRequestImage = $createUserRequest->image;
        $imageDto = $createUserRequestImage ?
            new UploadedImageDto(
                tempPath : $createUserRequestImage->tempName,
                originalName : $createUserRequestImage->name,
                extension : $createUserRequestImage->extension
            ) : null;

        $dto = new CreateUserDto(
            name: $createUserRequest->name,
            surname: $createUserRequest->surname,
            password: $createUserRequest->password,
            image: $imageDto,
        );

        $this->response->statusCode = HttpStatus::CREATED;
        return $this->userService->create($dto);
    }
}
