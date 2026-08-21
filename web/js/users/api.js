export async function loadUsers(page = 1) {
  const response = await fetch(`/api/users?page=${page}`);

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }

  return {
    users: await response.json(),
    pagination: {
      totalCount: Number(response.headers.get('X-Pagination-Total-Count')),
      pageCount: Number(response.headers.get('X-Pagination-Page-Count')),
      currentPage: Number(response.headers.get('X-Pagination-Current-Page')),
      perPage: Number(response.headers.get('X-Pagination-Per-Page')),
    },
  };
}

export async function deleteUser(id) {
  const response = await fetch(`/api/users/${id}`, {
    method: 'DELETE',
  });

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }
}
