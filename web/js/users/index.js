import { loadUsers, deleteUser } from './api.js';
import { renderUsers } from './table.js';
import { renderPagination, initPagination } from './pagination.js';

let currentPage = 1;

async function refreshUsers(page = currentPage) {
  const result = await loadUsers(page);

  currentPage = result.pagination.currentPage;

  renderUsers(result.users);
  renderPagination(result.pagination);
}

function initDeleteHandler() {
  document
    .getElementById('users-table-body')
    ?.addEventListener('click', async (event) => {
      const button = event.target.closest('[data-action="delete"]');

      if (!button) {
        return;
      }

      const userId = button.dataset.userId;

      if (!userId) {
        return;
      }

      if (!window.confirm('Вы уверены, что хотите удалить пользователя?')) {
        return;
      }

      try {
        button.disabled = true;

        await deleteUser(userId);
        await refreshUsers();
      } catch (error) {
        console.error('Не удалось удалить пользователя:', error);
        button.disabled = false;
      }
    });
}

async function init() {
  initDeleteHandler();

  initPagination(async (page) => {
    if (page === currentPage) {
      return;
    }

    await refreshUsers(page);
  });

  try {
    await refreshUsers();
  } catch (error) {
    console.error('Не удалось загрузить пользователей:', error);
    document.getElementById('users-error')?.classList.remove('d-none');
  } finally {
    document.getElementById('users-loading')?.classList.add('d-none');
  }
}

init();
