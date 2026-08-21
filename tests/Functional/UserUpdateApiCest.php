<?php

declare(strict_types=1);

namespace app\tests\Functional;

use app\models\User;
use app\tests\Support\Fixtures\UserFixture;
use app\tests\Support\FunctionalTester;
use Codeception\Util\HttpCode;
use Yii;

class UserUpdateApiCest
{
    private array $_uploadedFiles = [];
    public function _before(FunctionalTester $I): void
    {
        $I->haveFixtures([
            'user' => [
                'class' => UserFixture::class,
            ],
        ]);
    }

    public function _after(): void
    {
        foreach ($this->_uploadedFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        $this->_uploadedFiles = [];
    }

    public function updateUser(FunctionalTester $I): void
    {
        $I->wantTo('Update a user');
        $I->haveHttpHeader('Content-Type', 'application/json');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendPatch(
            '/api/users/' . $user->id,
            $this->json([
                'name' => 'Ella',
                'surname' => 'Ludoedka',
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'id' => $user->id,
            'name' => 'Ella',
            'surname' => 'Ludoedka',
        ]);

        $I->seeRecord(User::class, [
            'id' => $user->id,
            'name' => 'Ella',
            'surname' => 'Ludoedka',
        ]);
    }

    public function updateUserViaMultipartForm(FunctionalTester $I): void
    {
        $I->wantTo('Update a user via the multipart web form');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendPost(
            '/api/users/' . $user->id,
            [
                '_method' => 'PATCH',
                'name' => 'Ella',
                'surname' => 'Ludoedka',
            ],
            [
                'image' => codecept_data_dir('images/user.jpg'),
            ],
        );

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson([
            'id' => $user->id,
            'name' => 'Ella',
            'surname' => 'Ludoedka',
        ]);

        /** @var User $updatedUser */
        $updatedUser = $I->grabRecord(User::class, [
            'id' => $user->id,
            'name' => 'Ella',
            'surname' => 'Ludoedka',
        ]);

        $I->assertNotNull($updatedUser->image);
        $I->assertFileExists(Yii::getAlias('@webroot') . $updatedUser->image);

        $this->_uploadedFiles[] = Yii::getAlias('@webroot') . $updatedUser->image;
    }

    public function updateOnlyNameDoesNotChangeOtherFields(FunctionalTester $I): void
    {
        $I->wantTo('Update only user name');
        $I->haveHttpHeader('Content-Type', 'application/json');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $oldPasswordHash = $user->password_hash;

        $I->sendPatch(
            '/api/users/' . $user->id,
            $this->json([
                'name' => 'Ella',
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();

        /** @var User $updatedUser */
        $updatedUser = $I->grabRecord(User::class, [
            'id' => $user->id,
        ]);

        $I->assertSame('Ella', $updatedUser->name);
        $I->assertSame('Bender', $updatedUser->surname);
        $I->assertSame($oldPasswordHash, $updatedUser->password_hash);
    }

    public function updateUserCanClearSurname(FunctionalTester $I): void
    {
        $I->wantTo('Clear user surname');

        $I->haveHttpHeader('Content-Type', 'application/json');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendPatch(
            '/api/users/' . $user->id,
            $this->json([
                'surname' => null,
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'surname' => null,
        ]);

        $I->seeRecord(User::class, [
            'id' => $user->id,
            'surname' => null,
        ]);
    }

    public function updateUserWithEmptyNameFails(FunctionalTester $I): void
    {
        $I->wantTo('Update a user with empty name fails');

        $I->haveHttpHeader('Content-Type', 'application/json');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendPatch(
            '/api/users/' . $user->id,
            $this->json([
                'name' => '',
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'name' => [
                    'Поле «Имя» обязательно для заполнения.',
                ],
            ],
        ]);
    }

    public function updateUserWithEmptyPasswordFails(FunctionalTester $I): void
    {
        $I->wantTo('Update a user with empty password fails');

        $I->haveHttpHeader('Content-Type', 'application/json');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $I->sendPatch(
            '/api/users/' . $user->id,
            $this->json([
                'password' => '',
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $I->seeResponseIsJson();

        $I->seeResponseContainsJson([
            'errors' => [
                'password' => [
                    'Поле «Пароль» обязательно для заполнения.',
                ],
            ],
        ]);
    }

    public function updateNonExistingUserFails(FunctionalTester $I): void
    {
        $I->wantTo('Update non-existing user fails');

        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->sendPatch(
            '/api/users/999999',
            $this->json([
                'name' => 'Ella',
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::NOT_FOUND);
        $I->seeResponseIsJson();
    }

    public function updateUserPassword(FunctionalTester $I): void
    {
        $I->wantTo('Update a user password');

        $I->haveHttpHeader('Content-Type', 'application/json');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
        ]);

        $oldHash = $user->password_hash;

        $I->sendPatch(
            '/api/users/' . $user->id,
            $this->json([
                'password' => 'NewStrongPassword',
            ]),
        );

        $I->seeResponseCodeIs(HttpCode::OK);

        /** @var User $updatedUser */
        $updatedUser = $I->grabRecord(User::class, [
            'id' => $user->id,
        ]);

        $I->assertNotSame($oldHash, $updatedUser->password_hash);

        $I->assertTrue(
            Yii::$app->security->validatePassword(
                'NewStrongPassword',
                $updatedUser->password_hash,
            ),
        );
    }

    public function updateUserImage(FunctionalTester $I): void
    {
        $I->wantTo('Update user image');

        /** @var User $user */
        $user = $I->grabRecord(User::class, [
            'name' => 'Ostap',
            'surname' => 'Bender',
        ]);

        $oldImagePath = '/uploads/api/users/old-ostap.jpg';
        $oldImageFullPath = Yii::getAlias('@webroot') . $oldImagePath;

        if (!is_dir(dirname($oldImageFullPath))) {
            mkdir(dirname($oldImageFullPath), 0775, true);
        }

        copy(
            codecept_data_dir('images/user.jpg'),
            $oldImageFullPath,
        );

        $user->image = $oldImagePath;
        $user->save(false);

        $I->assertFileExists($oldImageFullPath);

        $I->sendPatch(
            '/api/users/' . $user->id,
            [],
            [
                'image' => codecept_data_dir('images/user.jpg'),
            ],
        );

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->seeResponseIsJson();

        /** @var User $updatedUser */
        $updatedUser = $I->grabRecord(User::class, [
            'id' => $user->id,
        ]);

        $I->assertNotNull($updatedUser->image);
        $I->assertNotSame($oldImagePath, $updatedUser->image);

        $newImageFullPath = Yii::getAlias('@webroot') . $updatedUser->image;

        $I->assertFileExists($newImageFullPath);
        $I->assertFileDoesNotExist($oldImageFullPath);

        $this->_uploadedFiles[] = $newImageFullPath;
    }

    private function json(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR);
    }
}
