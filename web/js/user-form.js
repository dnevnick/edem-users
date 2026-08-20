const form = document.getElementById('user-form');

if (!form) {
  throw new Error('User form not found');
}

const userId = form.dataset.userId;

async function loadUser(id) {
  const response = await fetch(`/api/users/${id}`);

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }

  return response.json();
}

function fillForm(user) {
  form.elements.name.value = user.name ?? '';
  form.elements.surname.value = user.surname ?? '';
}

function clearErrors() {
  form.querySelectorAll('.is-invalid').forEach((element) => {
    element.classList.remove('is-invalid');
  });

  form.querySelectorAll('[data-error-for]').forEach((element) => {
    element.textContent = '';
  });
}

function showValidationErrors(errors) {
  Object.entries(errors).forEach(([field, messages]) => {
    const input = form.elements[field];
    const error = form.querySelector(`[data-error-for="${field}"]`);

    if (!input || !error) {
      return;
    }

    input.classList.add('is-invalid');
    error.textContent = messages[0] ?? '';
  });
}

async function submitForm() {
  clearErrors();

  const formData = new FormData(form);

  if (userId && !formData.get('password')) {
    formData.delete('password');
  }

  const url = userId
    ? `/api/users/${userId}`
    : '/api/users';

  const options = {
    method: 'POST',
    body: formData,
  };

  if (userId) {
    options.headers = {
      'X-Http-Method-Override': 'PATCH',
    };
  }

  const response = await fetch(url, options);

  if (response.status === 422) {
    const data = await response.json();
    showValidationErrors(data.errors ?? {});
    return;
  }

  if (!response.ok) {
    throw new Error(`HTTP error: ${response.status}`);
  }

  window.location.href = '/users';
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();

  try {
    await submitForm();
  } catch (error) {
    console.error('Не удалось сохранить пользователя:', error);
  }
});

async function init() {
  if (!userId) {
    return;
  }

  try {
    const user = await loadUser(userId);
    fillForm(user);

    document.getElementById('user-form-loading')?.classList.add('d-none');
    form.classList.remove('d-none');
  } catch (error) {
    console.error('Не удалось загрузить пользователя:', error);
  }
}

init();
