<?php

namespace app\tests\Support\Fixtures;

use yii\test\ActiveFixture;
use app\models\User;

class UserFixture extends ActiveFixture
{
    public $modelClass = User::class;
}
