<?php

declare(strict_types=1);

/** @var yii\web\View $this */

$this->registerJsFile(
    '@web/js/users/index.js',
    [
        'type' => 'module',
    ],
);

$this->title = 'Пользователи';
?>

<div class="users-page">
    <div class="users-page__header">
        <h1 class="users-page__title">
            Пользователи
        </h1>

        <a href="/users/create" class="btn btn-primary">
            Добавить пользователя
        </a>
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
        <nav
            id="users-pagination"
            class="mt-3 d-none"
            aria-label="Пагинация пользователей"
        >
            <ul class="pagination justify-content-center mb-0"></ul>
        </nav>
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
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 16 16"
                    fill="currentColor"
                >
                    <path
                        d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6"
                    />
                    <path
                        d="M14 14s-1-4-6-4-6 4-6 4 1 0 6 0 6 0 6 0"
                    />
                </svg>
            </div>
        </td>

        <td data-field="name"></td>
        <td data-field="surname"></td>

        <td>
            <div class="users-table__actions">
                <a
                    href="#"
                    class="btn btn-sm btn-outline-primary"
                    data-action="edit"
                >
                    Редактировать
                </a>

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
