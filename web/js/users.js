async function loadUsers() {
  const response = await fetch('/api/users');

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }

  return response.json();
}

function createUserRow(user) {
  const template = document.getElementById('user-row-template');
  const row = template.content.firstElementChild.cloneNode(true);

  row.querySelector('[data-field="id"]').textContent = user.id;
  row.querySelector('[data-field="name"]').textContent = user.name;
  row.querySelector('[data-field="surname"]').textContent = user.surname ?? '—';

  const editButton = row.querySelector('[data-action="edit"]');
  const deleteButton = row.querySelector('[data-action="delete"]');

  editButton.href = `/users/${user.id}/edit`;
  editButton.dataset.userId = user.id;
  deleteButton.dataset.userId = user.id;

  if (user.image) {
    const image = row.querySelector('[data-field="image"]');
    const placeholder = row.querySelector('[data-field="image-placeholder"]');

    image.src = user.image;
    image.classList.remove('d-none');
    placeholder.classList.add('d-none');
  }

  return row;
}

function renderUsers(users) {
  const body = document.getElementById('users-table-body');
  const table = document.getElementById('users-table-wrapper');
  const empty = document.getElementById('users-empty');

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

async function init() {
  const loading = document.getElementById('users-loading');
  const error = document.getElementById('users-error');

  try {
    const users = await loadUsers();

    renderUsers(users);
  } catch (exception) {
    console.error(exception);
    error.classList.remove('d-none');
  } finally {
    loading.classList.add('d-none');
  }
}

init();
