<?php

declare(strict_types=1);

namespace app\commands;

use app\dto\CreateUserDto;
use app\services\UserService;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\base\Module;

class SeedController extends Controller
{
    public function __construct(
        string $id,
        Module $module,
        private readonly UserService $userService,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionUsers(): int
    {
        $users = [
            [
                'name' => 'Ostap',
                'surname' => 'Bender',
                'password' => 'password123',
            ],
            [
                'name' => 'Kisa',
                'surname' => 'Vorobyaninov',
                'password' => 'password123',
            ],
            [
                'name' => 'Ella',
                'surname' => 'Ludoedka',
                'password' => 'password123',
            ],
            [
                'name' => 'Shura',
                'surname' => 'Balaganov',
                'password' => 'password123',
            ],
            [
                'name' => 'Adam',
                'surname' => null,
                'password' => 'password123',
            ],
        ];

        foreach ($users as $data) {
            $this->userService->create(
                new CreateUserDto(
                    name: $data['name'],
                    surname: $data['surname'],
                    password: $data['password'],
                    image: null,
                ),
            );
        }

        $this->stdout(sprintf(
            "Создано пользователей: %d\n",
            count($users),
        ));

        return ExitCode::OK;
    }
}
