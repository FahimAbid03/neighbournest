// FormData goes to the PHP controller. It always replies with JSON.
async function send(url, data) {
  try {
    const response = await fetch(url, {
      method: 'POST',
      headers: {'X-CSRF-Token': csrf},
      body: data
    });
    const result = await response.json();
    if (!result.valid) {
      for (const [field, message] of Object.entries(result.errors)) {
        if (byId(field) && byId(field + 'Error')) showError(field, message);
        else showMessage(message);
      }
      return null;
    }
    if (result.next) location.href = 'index.php?page=' + result.next;
    return result;
  } catch (error) {
    showMessage('Could not reach the server. Check Apache and MySQL.');
    return null;
  }
}

async function submitForm(form) {
  const data = new FormData(form);
  if (query.has('id')) data.set('id', query.get('id'));
  if (form.id === 'contentForm') data.set('type', query.get('type') || 'event');
  form.dataset.validating = 'yes';
  const result = await send(form.action, data);
  delete form.dataset.validating;
  return result;
}

async function action(name, id, choice = '', type = '') {
  const data = new FormData();
  if (id) data.set('id', id);
  data.set('choice', choice);
  data.set('type', type);
  return send('index.php?action=' + name, data);
}

const logout = byId('logout');
if (logout) logout.onclick = () => action('logout');

async function react(button, name, item, ids, field, render) {
  button.disabled = true;
  const result = await action(name, item.id);
  button.disabled = false;
  if (!result) return;
  const index = ids.indexOf(item.id);
  if (index >= 0) ids.splice(index, 1);
  if (result.active) ids.push(item.id);
  item[field] = result.count;
  render();
}
