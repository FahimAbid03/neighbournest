const form = byId('issueForm');

form.addEventListener('submit', async function (event) {
  event.preventDefault();
  if (event.currentTarget.dataset.validating === 'yes') return;
  clearErrors();
  let valid = true;

  if (!checkRequired('title', 4)) valid = false;
  if (!checkRequired('category')) valid = false;
  if (!checkRequired('location', 3)) valid = false;
  if (!checkRequired('description', 10)) valid = false;

  if (valid) await submitForm(event.currentTarget);
});
