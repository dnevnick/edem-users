<?php

declare(strict_types=1);

/** @var yii\web\View $this */

$this->registerJsFile(
    '@web/js/users.js',
    ['depends' => [\yii\web\YiiAsset::class]],
);

$this->title = 'Пользователи';
?>

<div class="users-page">
    <div class="users-page__header">
        <h1 class="users-page__title">Пользователи</h1>

        <button
            type="button"
            class="btn btn-primary"
            id="create-user-button"
        >
            Добавить пользователя
        </button>
    </div>

    <div id="users-loading" class="users-loading">
        Загрузка...
    </div>

    <div id="users-error" class="users-error d-none">
        Не удалось загрузить пользователей.
    </div>

    <div id="users-empty" class="users-empty d-none">
        Пользователей пока нет.
    </div>

    <div id="users-table-wrapper" class="table-responsive d-none">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Имя</th>
                <th>Фамилия</th>
                <th class="text-end">Действия</th>
            </tr>
            </thead>

            <tbody id="users-table-body"></tbody>
        </table>
    </div>
</div>

<template id="user-row-template">
    <tr>
        <td data-field="id"></td>

        <td>
            <img
                data-field="image"
                class="users-table__image d-none"
                alt=""
            >

            <div
                data-field="image-placeholder"
                class="users-table__image-placeholder"
                aria-hidden="true"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person"
                     viewBox="0 0 16 16">
                    <path
                        d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                </svg>
            </div>
        </td>

        <td data-field="name"></td>
        <td data-field="surname"></td>

        <td>
            <div class="users-table__actions">
                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary"
                    data-action="edit"
                >
                    Редактировать
                </button>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    data-action="delete"
                >
                    Удалить
                </button>
            </div>
        </td>
    </tr>
</template>
