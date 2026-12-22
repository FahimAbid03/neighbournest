const list = byId('issuesList');

for (const issue of app.issues) {
  const card = copyTemplate('issueCard', {
    title: issue.title,
    details: issue.location + ' · ' + issue.supports + ' supporters',
    status: issue.status
  });
  card.querySelector('[data-link]').href = 'index.php?page=issue-edit&id=' + issue.id;
  list.append(card);
}
