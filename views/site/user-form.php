<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int|null $userId */

$isEdit = $userId !== null;

$this->title = $isEdit
    ? 'Редактирование пользователя'
    : 'Добавление пользователя';

$this->registerJsFile(
    '@web/js/user-form.js',
    ['depends' => [\yii\web\YiiAsset::class]],
);
?>

<div class="user-form-page">
    <div class="user-form-page__header">
        <h1><?= $this->title ?></h1>

        <a href="/users" class="btn btn-outline-secondary">
            Назад
        </a>
    </div>

    <form
        id="user-form"
        class="user-form"
        enctype="multipart/form-data"
        data-user-id="<?= $userId ?? '' ?>"
    >
        <div class="mb-3">
            <label for="user-name" class="form-label">
                Имя
            </label>

            <input
                type="text"
                class="form-control"
                id="user-name"
                name="name"
            >

            <div
                class="invalid-feedback"
                data-error-for="name"
            ></div>
        </div>

        <div class="mb-3">
            <label for="user-surname" class="form-label">
                Фамилия
            </label>

            <input
                type="text"
                class="form-control"
                id="user-surname"
                name="surname"
            >

            <div
                class="invalid-feedback"
                data-error-for="surname"
            ></div>
        </div>

        <div class="mb-3">
            <label for="user-password" class="form-label">
                Пароль
            </label>

            <input
                type="password"
                class="form-control"
                id="user-password"
                name="password"
            >

            <div
                class="invalid-feedback"
                data-error-for="password"
            ></div>

            <?php if ($isEdit): ?>
                <div class="form-text">
                    Оставьте пустым, если не хотите менять пароль.
                </div>
            <?php endif ?>
        </div>

        <div class="mb-3">
            <label for="user-image" class="form-label">
                Изображение
            </label>

            <input
                type="file"
                class="form-control"
                id="user-image"
                name="image"
                accept="image/jpeg,image/png"
            >

            <div
                class="invalid-feedback"
                data-error-for="image"
            ></div>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? 'Сохранить изменения' : 'Создать пользователя' ?>
        </button>
    </form>
</div>
