const form = byId('profileForm');
byId('name').value = app.account.name;
byId('email').value = app.account.email;
byId('building').value = app.account.building;

form.addEventListener('submit', async function (event) {
  event.preventDefault();
  if (event.currentTarget.dataset.validating === 'yes') return;
  clearErrors();
  let valid = true;

  if (!checkRequired('name', 3)) valid = false;
  if (!checkEmail()) valid = false;
  if (!checkRequired('building', 2)) valid = false;

  const currentPassword = byId('currentPassword').value;
  const newPassword = byId('newPassword').value;
  const confirmation = byId('confirm').value;
  if (currentPassword || newPassword || confirmation) {
    if (!currentPassword) {
      showError('currentPassword', 'Enter your current password.');
      valid = false;
    } else {
      showSuccess('currentPassword');
    }
    if (newPassword.length < 8) {
      showError('newPassword', 'Enter at least 8 characters.');
      valid = false;
    } else {
      showSuccess('newPassword');
    }
    if (!confirmation || confirmation !== newPassword) {
      showError('confirm', 'Enter the same new password again.');
      valid = false;
    } else {
      showSuccess('confirm');
    }
  }

  if (valid) await submitForm(event.currentTarget);
});
