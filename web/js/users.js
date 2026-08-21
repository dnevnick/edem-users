async function loadUsers() {
  const response = await fetch('/api/users');

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }

  return response.json();
}

async function deleteUser(id) {
  const response = await fetch(`/api/users/${id}`, {
    method: 'DELETE',
  });

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }
}

function createUserRow(user) {
  const template = document.getElementById('user-row-template');

  if (!template) {
    throw new Error('User row template not found');
  }

  const row = template.content.firstElementChild.cloneNode(true);

  row.querySelector('[data-field="id"]').textContent = user.id;
  row.querySelector('[data-field="name"]').textContent = user.name;
  row.querySelector('[data-field="surname"]').textContent = user.surname ?? '—';

  const editButton = row.querySelector('[data-action="edit"]');
  const deleteButton = row.querySelector('[data-action="delete"]');

  editButton.href = `/users/${user.id}/edit`;
  deleteButton.dataset.userId = user.id;

  if (user.image) {
    const image = row.querySelector('[data-field="image"]');
    const placeholder = row.querySelector('[data-field="image-placeholder"]');

    image.src = user.image;
    image.alt = user.name;
    image.classList.remove('d-none');

    placeholder.classList.add('d-none');
  }

  return row;
}

function renderUsers(users) {
  const body = document.getElementById('users-table-body');
  const table = document.getElementById('users-table-wrapper');
  const empty = document.getElementById('users-empty');

  if (!body || !table || !empty) {
    return;
  }

  body.replaceChildren();

  if (users.length === 0) {
    empty.classList.remove('d-none');
    table.classList.add('d-none');
    return;
  }

  empty.classList.add('d-none');

  users.forEach((user) => {
    body.append(createUserRow(user));
  });

  table.classList.remove('d-none');
}

function showLoadError() {
  const error = document.getElementById('users-error');

  if (!error) {
    return;
  }

  error.classList.remove('d-none');
}

function hideLoadError() {
  const error = document.getElementById('users-error');

  if (!error) {
    return;
  }

  error.classList.add('d-none');
}

async function refreshUsers() {
  hideLoadError();

  const users = await loadUsers();

  renderUsers(users);
}

async function handleDelete(button) {
  const userId = button.dataset.userId;

  if (!userId) {
    return;
  }

  const confirmed = window.confirm(
    'Вы уверены, что хотите удалить пользователя?',
  );

  if (!confirmed) {
    return;
  }

  try {
    button.disabled = true;

    await deleteUser(userId);
    await refreshUsers();
  } catch (error) {
    console.error('Не удалось удалить пользователя:', error);
    button.disabled = false;

    showLoadError();
  }
}

function initDeleteHandler() {
  const tableBody = document.getElementById('users-table-body');

  if (!tableBody) {
    return;
  }

  tableBody.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-action="delete"]');

    if (!button) {
      return;
    }

    await handleDelete(button);
  });
}

async function init() {
  const loading = document.getElementById('users-loading');

  initDeleteHandler();

  try {
    await refreshUsers();
  } catch (error) {
    console.error('Не удалось загрузить пользователей:', error);

    showLoadError();
  } finally {
    loading?.classList.add('d-none');
  }
}

init();
