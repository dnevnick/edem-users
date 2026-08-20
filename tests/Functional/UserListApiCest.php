<?php

namespace app\tests\Functional;

use app\tests\Support\Fixtures\UserFixture;
use app\tests\Support\FunctionalTester;
use Codeception\Util\HttpCode;

class UserListApiCest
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
        $I->sendGet('/api/users');

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson([
            'name' => 'Kisa',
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
        $I->sendGet('/api/users');

        $I->dontSeeResponseContains('password');
        $I->dontSeeResponseContains('password_hash');
    }

    public function getPaginatedUsers(FunctionalTester $I): void
    {
        $I->wantTo('Get users list with paginated response');
        $I->sendGet('/api/users?page=1&per-page=1');

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();
        $I->seeHttpHeader('X-Pagination-Total-Count', '2');
        $I->seeHttpHeader('X-Pagination-Page-Count', '2');
        $I->seeHttpHeader('X-Pagination-Current-Page', '1');
        $I->seeHttpHeader('X-Pagination-Per-Page', '1');

        $firstPage = json_decode($I->grabResponse(), true);
        $I->assertCount(1, $firstPage);

        $I->sendGet('/api/users?page=2&per-page=1');

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();
        $I->seeHttpHeader('X-Pagination-Current-Page', '2');
        $I->seeHttpHeader('X-Pagination-Per-Page', '1');

        $secondPage = json_decode($I->grabResponse(), true);
        $I->assertCount(1, $secondPage);

        $I->assertNotSame($firstPage[0]['id'], $secondPage[0]['id']);
    }
}
