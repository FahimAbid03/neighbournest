const form = byId('loginForm');

form.addEventListener('submit', async function (event) {
  event.preventDefault();
  if (event.currentTarget.dataset.validating === 'yes') return;
  clearErrors();
  let valid = true;

  if (!checkEmail()) valid = false;
  if (byId('password').value.length < 8) {
    showError('password', 'Password must be at least 8 characters.');
    valid = false;
  } else {
    showSuccess('password');
  }

  if (valid) await submitForm(event.currentTarget);
});
