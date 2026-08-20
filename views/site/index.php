<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Главная';
?>

<div class="container py-5">
    <h1 class="mb-4">Управление пользователями</h1>

    <?= Html::a(
        'Пользователи',
        ['/users'],
        ['class' => 'btn btn-primary'],
    ) ?>
</div>
