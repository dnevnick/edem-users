export function renderPagination(pagination) {
  const container = document.getElementById('users-pagination');
  const list = container?.querySelector('.pagination');

  if (!container || !list) {
    return;
  }

  list.replaceChildren();

  if (pagination.pageCount <= 1) {
    container.classList.add('d-none');
    return;
  }

  container.classList.remove('d-none');

  for (let page = 1; page <= pagination.pageCount; page += 1) {
    const item = document.createElement('li');
    item.className = 'page-item';

    if (page === pagination.currentPage) {
      item.classList.add('active');
    }

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'page-link';
    button.textContent = page;
    button.dataset.page = page;

    item.append(button);
    list.append(item);
  }
}

export function initPagination(onPageChange) {
  const container = document.getElementById('users-pagination');

  container?.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-page]');

    if (!button) {
      return;
    }

    await onPageChange(Number(button.dataset.page));
  });
}
