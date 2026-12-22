const form = byId('pendingForm');
const request = app.members.find(function (member) {
  return member.id === app.account.requestId && member.status === 'Pending';
});

if (!request) {
  window.location.replace('index.php?page=membership');
} else {
  byId('name').value = request.name;
  byId('building').value = request.building;

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    if (event.currentTarget.dataset.validating === 'yes') return;
    clearErrors();
    let valid = true;

    if (!checkRequired('name', 3)) valid = false;
    if (!checkRequired('building', 2)) valid = false;

    if (valid) await submitForm(event.currentTarget);
  });
}
