<?php

namespace app\tests\Functional;

use app\components\HttpStatus;
use app\models\User;
use app\tests\Support\FunctionalTester;
use Yii;

class UserCreateApiCest
{
    public function createUser(FunctionalTester $I): void
    {
        $I->wantTo('Create a user');

        $I->sendPost('/users', [
            'name' => 'Ostap',
            'surname' => 'Bender',
            'password' => 'TheIceHasBroken',
        ]);

        $I->seeResponseCodeIs(HttpStatus::CREATED);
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

        $I->sendPost('/users', [
            'name' => 'Ostap',
            'password' => 'TheIceHasBroken',
        ]);

        $I->seeResponseCodeIs(HttpStatus::CREATED);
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

        $I->sendPost('/users', [
            'name' => 'Ostap'
        ]);

        $I->seeResponseCodeIs(HttpStatus::UNPROCESSABLE_ENTITY);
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

        $I->sendPost('/users', [
            'name' => 'Ostap',
            'password' => '',
        ]);

        $I->seeResponseCodeIs(HttpStatus::UNPROCESSABLE_ENTITY);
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

        $I->sendPost('/users', [
            'password' => 'TheIceHasBroken'
        ]);

        $I->seeResponseCodeIs(HttpStatus::UNPROCESSABLE_ENTITY);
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

        $I->sendPost('/users', [
            'name' => '',
            'password' => 'TheIceHasBroken'
        ]);

        $I->seeResponseCodeIs(HttpStatus::UNPROCESSABLE_ENTITY);
        $I->seeResponseContainsJson([
            'errors' => [
                'name' => [
                    'Поле «Имя» обязательно для заполнения.',
                ],
            ],
        ]);
    }
}
