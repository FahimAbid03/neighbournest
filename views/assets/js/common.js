const query = new URLSearchParams(location.search);
let messageTimer;

function byId(id) {
  return document.getElementById(id);
}

function setText(id, text) {
  byId(id).textContent = text;
}

function value(id) {
  return byId(id).value.trim();
}

function drawBadge(element, text) {
  element.textContent = text;
  element.className = 'pill ' + text.toLowerCase().replaceAll(' ', '-');
}

function showMessage(message) {
  const box = byId('toast');
  box.hidden = false;
  box.textContent = message;
  clearTimeout(messageTimer);
  messageTimer = setTimeout(function () {
    box.hidden = true;
  }, 3200);
}

function clearErrors() {
  for (const error of document.querySelectorAll('.error')) {
    error.textContent = '';
  }
  for (const field of document.querySelectorAll('.errorBorder, .successBorder')) {
    field.classList.remove('errorBorder', 'successBorder');
    field.removeAttribute('aria-invalid');
  }
}

function showError(id, message) {
  byId(id).classList.add('errorBorder');
  byId(id).setAttribute('aria-invalid', 'true');
  setText(id + 'Error', message);
  return false;
}

function showSuccess(id) {
  byId(id).classList.add('successBorder');
  return true;
}

function checkRequired(id, minimum = 1) {
  if (!value(id)) return showError(id, 'This field is required.');
  if (value(id).length < minimum) {
    return showError(id, 'Enter at least ' + minimum + ' characters.');
  }
  return showSuccess(id);
}

function checkEmail() {
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value('email'))) {
    return showError('email', 'Enter a valid email address.');
  }
  return showSuccess('email');
}

function setupFilters(onChange) {
  const buttons = document.querySelectorAll('[data-filter]');
  for (const button of buttons) {
    button.addEventListener('click', function () {
      for (const other of buttons) {
        other.classList.toggle('active', other === button);
        other.setAttribute('aria-pressed', String(other === button));
      }
      onChange(button.dataset.filter);
    });
  }
}

function copyTemplate(id, values = {}) {
  const copy = byId(id).content.cloneNode(true);
  for (const name in values) {
    const target = copy.querySelector('[data-value="' + name + '"]');
    if (target.classList.contains('pill')) drawBadge(target, values[name]);
    else target.textContent = values[name];
  }
  return copy;
}

function selectedId(fallback = 1) {
  if (!query.has('id')) return fallback;
  const id = query.get('id');
  return /^[1-9][0-9]*$/.test(id) ? Number(id) : 0;
}

window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
