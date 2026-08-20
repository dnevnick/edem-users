<?php

namespace app\controllers;

use app\components\HttpStatus;
use app\dto\CreateUserDto;
use app\dto\UpdateUserDto;
use app\dto\UploadedImageDto;
use app\exceptions\UserNotFoundException;
use app\models\User;
use app\requests\CreateUserRequest;
use app\requests\UpdateUserRequest;
use app\responses\ErrorResponse;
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

    public function actionView(int $id): User|array
    {
        try {
            return $this->userService->getById($id);
        } catch (UserNotFoundException $exception) {
            $this->response->statusCode = HttpStatus::NOT_FOUND;

            return ErrorResponse::fromMessage($exception->getMessage());
        }
    }

    public function actionCreate(): User|array
    {
        $createUserRequest = new CreateUserRequest();
        $createUserRequest->load($this->request->bodyParams, '');
        $createUserRequest->image = UploadedFile::getInstanceByName('image');

        if (!$createUserRequest->validate()) {
            $this->response->statusCode = HttpStatus::UNPROCESSABLE_ENTITY;

            return ValidationErrorResponse::fromModel($createUserRequest);
        }

        $imageDto = $this->createUploadedImageDto($createUserRequest->image);

        $dto = new CreateUserDto(
            name: $createUserRequest->name,
            surname: $createUserRequest->surname,
            password: $createUserRequest->password,
            image: $imageDto,
        );

        $this->response->statusCode = HttpStatus::CREATED;
        return $this->userService->create($dto);
    }

    public function actionUpdate(int $id): User|array
    {
        $body = $this->request->bodyParams;

        $updateUserRequest = new UpdateUserRequest();
        $updateUserRequest->hasName = array_key_exists('name', $body);
        $updateUserRequest->hasPassword = array_key_exists('password', $body);

        $updateUserRequest->load($body, '');
        $updateUserRequest->image = UploadedFile::getInstanceByName('image');

        if (!$updateUserRequest->validate()) {
            $this->response->statusCode = HttpStatus::UNPROCESSABLE_ENTITY;
            return ValidationErrorResponse::fromModel($updateUserRequest);
        }

        $imageDto = $this->createUploadedImageDto($updateUserRequest->image);

        $dto = new UpdateUserDto(
            id: $id,
            hasName: array_key_exists('name', $body),
            name: $updateUserRequest->name,
            hasSurname: array_key_exists('surname', $body),
            surname: $updateUserRequest->surname,
            hasPassword: array_key_exists('password', $body),
            password: $updateUserRequest->password,
            image: $imageDto,
        );

        try {
            return $this->userService->update($dto);
        } catch (UserNotFoundException $exception) {
            $this->response->statusCode = HttpStatus::NOT_FOUND;

            return ErrorResponse::fromMessage($exception->getMessage());
        }
    }

    public function actionDelete(int $id): ?array
    {
        try {
            $this->userService->delete($id);
        } catch (UserNotFoundException $exception) {
            $this->response->statusCode = HttpStatus::NOT_FOUND;

            return ErrorResponse::fromMessage($exception->getMessage());
        }

        $this->response->statusCode = HttpStatus::NO_CONTENT;

        return null;
    }

    private function createUploadedImageDto(?UploadedFile $image): ?UploadedImageDto
    {
        if ($image === null) {
            return null;
        }

        return new UploadedImageDto(
            tempPath: $image->tempName,
            originalName: $image->name,
            extension: $image->extension,
        );
    }
}
