<?php

namespace app\tests\Functional;

use app\models\User;
use app\tests\Support\Fixtures\UserFixture;
use app\tests\Support\FunctionalTester;
use Codeception\Util\HttpCode;

class UserViewApiCest
{
    public function _before(FunctionalTester $I): void
    {
        $I->haveFixtures([
            'user' => [
                'class' => UserFixture::class,
            ],
        ]);
    }

    public function getUser(FunctionalTester $I): void
    {
        $I->wantTo('Get a user');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendGet('/api/users/' . $user->id);

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'id' => $user->id,
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->seeResponseMatchesJsonType([
            'id' => 'integer',
            'name' => 'string',
            'surname' => 'string|null',
            'image' => 'string|null',
        ]);

        $I->dontSeeResponseContains('password');
        $I->dontSeeResponseContains('password_hash');
    }

    public function getNonExistingUserFails(FunctionalTester $I): void
    {
        $I->wantTo('Get non-existing user fails');

        $I->sendGet('/api/users/999999');

        $I->seeResponseCodeIs(HttpCode::NOT_FOUND);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'error' => 'Пользователь не найден.',
        ]);
    }
}
