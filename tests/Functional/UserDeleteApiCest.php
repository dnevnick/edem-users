<?php

namespace app\tests\Functional;

use app\models\User;
use app\tests\Support\Fixtures\UserFixture;
use app\tests\Support\FunctionalTester;
use Codeception\Util\HttpCode;
use Yii;

class UserDeleteApiCest
{
    public function _before(FunctionalTester $I): void
    {
        $I->haveFixtures([
            'user' => [
                'class' => UserFixture::class,
            ],
        ]);
    }

    public function deleteUser(FunctionalTester $I): void
    {
        $I->wantTo('Delete a user');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendDelete('/api/users/' . $user->id);

        $I->seeResponseCodeIs(HttpCode::NO_CONTENT);
        $I->seeResponseEquals('');

        $I->dontSeeRecord(User::class, [
            'id' => $user->id,
        ]);
    }

    public function deleteNonExistingUserFails(FunctionalTester $I): void
    {
        $I->wantTo('Delete non-existing user fails');

        $I->sendDelete('/api/users/999999');

        $I->seeResponseCodeIs(HttpCode::NOT_FOUND);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'error' => 'Пользователь не найден.',
        ]);
    }

    public function deleteUserWithImage(FunctionalTester $I): void
    {
        $I->wantTo('Delete user with image');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $imagePath = '/uploads/api/users/delete-test.jpg';
        $imageFullPath = Yii::getAlias('@webroot') . $imagePath;

        if (!is_dir(dirname($imageFullPath))) {
            mkdir(dirname($imageFullPath), 0775, true);
        }

        copy(
            codecept_data_dir('images/user.jpg'),
            $imageFullPath,
        );

        $user->image = $imagePath;
        $user->save(false);

        $I->assertFileExists($imageFullPath);

        $I->sendDelete('/api/users/' . $user->id);

        $I->seeResponseCodeIs(HttpCode::NO_CONTENT);

        $I->dontSeeRecord(User::class, [
            'id' => $user->id,
        ]);

        $I->assertFileDoesNotExist($imageFullPath);
    }
}
