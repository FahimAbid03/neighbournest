const issue = app.issues.find(item => item.id === selectedId());

if (issue) {
  byId('issueDetails').hidden = false;
  setText('issueTitle', issue.title);
  setText('issueDescription', issue.description);
  setText('issueLocation', 'Location: ' + issue.location);
  drawBadge(byId('issueStatus'), issue.status);

  for (const update of issue.updates) {
    const item = copyTemplate('updateItem');
    item.firstElementChild.textContent = update;
    byId('issueUpdates').append(item);
  }
  showSupport();
  byId('supportButton').addEventListener('click', toggleSupport);
} else {
  byId('missingIssue').hidden = false;
}

function showSupport() {
  const supported = app.supportedIssues.includes(issue.id);
  setText('supportButton', (supported ? 'Remove support' : 'Support issue') + ' · ' + issue.supports);
  byId('supportButton').setAttribute('aria-pressed', String(supported));
}

function toggleSupport() {
  react(byId('supportButton'), 'support', issue, app.supportedIssues, 'supports', showSupport);
}
