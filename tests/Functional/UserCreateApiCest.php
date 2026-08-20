<?php

namespace app\tests\Functional;

use app\models\User;
use app\tests\Support\FunctionalTester;
use Codeception\Util\HttpCode;
use Yii;

class UserCreateApiCest
{
    private array $_uploadedFiles = [];

    public function _after(): void
    {
        foreach ($this->_uploadedFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        $this->_uploadedFiles = [];
    }
    public function createUser(FunctionalTester $I): void
    {
        $I->wantTo('Create a user');

        $I->sendPost('/api/users', [
            'name' => 'Ostap',
            'surname' => 'Bender',
            'password' => 'TheIceHasBroken',
        ]);

        $I->seeResponseCodeIs(HttpCode::CREATED);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson([
            'name' => 'Ostap',
            'surname' => 'Bender',
            'image' => null
        ]);
        $I->dontSeeResponseContains('password');
        $I->dontSeeResponseContains('password_hash');
        $I->seeResponseMatchesJsonType([
            'id' => 'integer',
            'name' => 'string',
            'surname' => 'string|null',
            'image' => 'string|null',

        ]);

        $I->seeRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
            'image' => null,
        ]);

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->assertNotSame('TheIceHasBroken', $user->password_hash);
        $I->assertTrue(
            Yii::$app->security->validatePassword(
                'TheIceHasBroken',
                $user->password_hash,
            ),
        );
    }

    public function createUserWithoutSurname(FunctionalTester $I): void
    {
        $I->wantTo('Create a user without surname');

        $I->sendPost('/api/users', [
            'name' => 'Ostap',
            'password' => 'TheIceHasBroken',
        ]);

        $I->seeResponseCodeIs(HttpCode::CREATED);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'name' => 'Ostap',
            'surname' => null,
            'image' => null,
        ]);

        $I->seeRecord(User::class, [
            'name' => 'Ostap',
            'surname' => null,
        ]);
    }

    public function createUserWithoutPasswordFails(FunctionalTester $I): void
    {
        $I->wantTo('Create a user without password must fails');

        $I->sendPost('/api/users', [
            'name' => 'Ostap'
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseContainsJson([
            'errors' => [
                'password' => [
                    'Поле «Пароль» обязательно для заполнения.',
                ],
            ],
        ]);
    }

    public function createUserWithEmptyPasswordFails(FunctionalTester $I): void
    {
        $I->wantTo('Create a user with empty password must fails');

        $I->sendPost('/api/users', [
            'name' => 'Ostap',
            'password' => '',
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseContainsJson([
            'errors' => [
                'password' => [
                    'Поле «Пароль» обязательно для заполнения.',
                ],
            ],
        ]);
    }

    public function createUserWithoutNameFails(FunctionalTester $I): void
    {
        $I->wantTo('Create a user without name must fails');

        $I->sendPost('/api/users', [
            'password' => 'TheIceHasBroken'
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseContainsJson([
            'errors' => [
                'name' => [
                    'Поле «Имя» обязательно для заполнения.',
                ],
            ],
        ]);
    }

    public function createUserWithEmptyNameFails(FunctionalTester $I): void
    {
        $I->wantTo('Create a user with empty name must fails');

        $I->sendPost('/api/users', [
            'name' => '',
            'password' => 'TheIceHasBroken'
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseContainsJson([
            'errors' => [
                'name' => [
                    'Поле «Имя» обязательно для заполнения.',
                ],
            ],
        ]);
    }

    public function createUserWithInvalidNameTypeFails(FunctionalTester $I): void
    {
        $I->wantTo('Create user with invalid name type fails');

        $I->sendPost('/api/users', [
            'name' => ['Ostap'],
            'password' => 'TheIceHasBroken',
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'name' => [
                    'Поле «Имя» должно быть строкой.',
                ],
            ],
        ]);
    }

    public function createUserWithInvalidPasswordTypeFails(FunctionalTester $I): void
    {
        $I->sendPost('/api/users', [
            'name' => 'Ostap',
            'password' => ['invalid'],
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'password' => [
                    'Поле «Пароль» должно быть строкой.',
                ],
            ],
        ]);
    }

    public function createUserWithInvalidSurnameTypeFails(FunctionalTester $I): void
    {
        $I->sendPost('/api/users', [
            'name' => 'Ostap',
            'surname' => ['invalid'],
            'password' => 'TheIceHasBroken',
        ]);

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'surname' => [
                    'Поле «Фамилия» должно быть строкой.',
                ],
            ],
        ]);
    }

    public function createUserWithImage(FunctionalTester $I): void
    {
        $I->wantTo('Create a user with image');

        $I->sendPost(
            '/api/users',
            [
                'name' => 'Ostap',
                'password' => 'TheIceHasBroken'
            ],
            [
                'image' => codecept_data_dir('images/user.jpg'),
            ]
        );

        $I->seeResponseCodeIs(HttpCode::CREATED);
        $I->seeResponseIsJson();

        $I->seeResponseMatchesJsonType([
            'id' => 'integer',
            'name' => 'string',
            'image' => 'string',
        ]);

        $response = json_decode($I->grabResponse(), true);
        $I->assertNotEmpty($response['image']);

        /** @var User $user */
        $user = $I->grabRecord(User::class, ['name' => 'Ostap']);

        $I->assertSame($response['image'], $user->image);

        $filePath = Yii::getAlias('@webroot') . $response['image'];
        $I->assertFileExists($filePath);

        $this->_uploadedFiles[] = $filePath;
    }

    public function createUserWithIncorrectImageTypeFails(FunctionalTester $I): void
    {
        $I->wantTo('Create a user with incorrect image type');

        $I->sendPost(
            '/api/users',
            [
                'name' => 'Ostap',
                'password' => 'TheIceHasBroken'
            ],
            [
                'image' => codecept_data_dir('not_image.txt'),
            ]
        );

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'image' => [
                    'Поле «Изображение» должно содержать изображение формата JPG, JPEG или PNG.',
                ],
            ],
        ]);
    }

    public function createUserWithIncorrectImageFails(FunctionalTester $I): void
    {
        $I->wantTo('Create a user with incorrect fake image');

        $I->sendPost(
            '/api/users',
            [
                'name' => 'Ostap',
                'password' => 'TheIceHasBroken'
            ],
            [
                'image' => codecept_data_dir('images/fake.jpg'),
            ]
        );

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'image' => [
                    'Поле «Изображение» должно содержать изображение формата JPG, JPEG или PNG.',
                ],
            ],
        ]);
    }
}
