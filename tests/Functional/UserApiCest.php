<?php

namespace app\tests\Functional;

use app\tests\Support\Fixtures\UserFixture;
use app\tests\Support\FunctionalTester;

class UsersApiCest
{
    public function _before(FunctionalTester $I): void
    {
        $I->haveFixtures([
            'user' => [
                'class' => UserFixture::class,
            ]
        ]);
    }
    public function getUsers(FunctionalTester $I): void
    {
        $I->wantTo('Get user list');
        $I->sendGet('/users');

        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson([
            'name' => 'Petr',
            'surname' => null,
            'image' => null,
        ]);
        $I->seeResponseMatchesJsonType([
            'id' => 'integer',
            'name' => 'string',
            'surname' => 'string|null',
            'image' => 'string|null',

        ], '$[*]');
    }

    public function getUsersResponseDoesntContainPasswords(FunctionalTester $I): void
    {
        $I->wantTo('Check that user passwords are not shown');
        $I->sendGet('/users');

        $I->dontSeeResponseContains('password_hash');
    }
}
