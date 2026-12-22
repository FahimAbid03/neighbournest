const form = byId('contentForm');
const isService = query.get('type') === 'service';
const items = isService ? app.services : app.events;
const isEditing = query.has('id');
const item = items.find(row => row.id === selectedId(0));
const back = isService ? 'index.php?page=content&type=service' : 'index.php?page=content';
const heading = document.querySelector('.page-title h1');

if (isEditing && !item) window.location.replace(back);

form.querySelector('a').href = back;
byId(isService ? 'serviceTab' : 'eventTab').classList.add('active');
byId('typeTabs').hidden = Boolean(item);
heading.textContent = (item ? 'Edit ' : 'Add ') + (isService ? 'a local service' : 'a community event');

if (isService) {
  document.querySelector('label[for="title"]').textContent = 'Service name';
  document.querySelector('label[for="details"]').textContent = 'Category';
  document.querySelector('label[for="location"]').textContent = 'Location or public contact';
  byId('details').placeholder = 'Repairs, Grocery or Tutoring';
}

if (item) {
  byId('title').value = isService ? item.name : item.title;
  byId('details').value = isService ? item.category : item.time;
  byId('location').value = item.location;
  byId('description').value = item.description;
}

form.addEventListener('submit', async function (event) {
  event.preventDefault();
  if (event.currentTarget.dataset.validating === 'yes') return;
  clearErrors();
  let valid = true;

  if (!checkRequired('title', 3)) valid = false;
  if (!checkRequired('details', 3)) valid = false;
  if (!checkRequired('location', 3)) valid = false;
  if (!checkRequired('description', 5)) valid = false;

  if (valid) await submitForm(event.currentTarget);
});
