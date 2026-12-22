const issue = app.issues.find(item => item.id === selectedId(0));
const form = byId('issueEditForm');

if (issue) {
  byId('issueEditor').hidden = false;
  setText('issueTitle', issue.title);
  byId('status').value = issue.status;
  form.addEventListener('submit', saveIssueUpdate);
} else {
  byId('missingIssue').hidden = false;
}

async function saveIssueUpdate(event) {
  event.preventDefault();
  if (event.currentTarget.dataset.validating === 'yes') return;
  clearErrors();
  let valid = true;

  if (!checkRequired('status')) valid = false;
  if (!checkRequired('progress', 5)) valid = false;

  if (valid) await submitForm(event.currentTarget);
}
