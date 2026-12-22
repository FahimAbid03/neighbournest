setText('openCount', app.issues.filter(issue => issue.status === 'Open').length);
setText('progressCount', app.issues.filter(issue => issue.status === 'In progress').length);
setText('resolvedCount', app.issues.filter(issue => issue.status === 'Resolved').length);

function showIssues(status) {
  const list = byId('issuesList');
  list.replaceChildren();
  for (const issue of app.issues) {
    if (status !== 'All' && issue.status !== status) continue;
    const card = copyTemplate('issueCard', {
      title: issue.title,
      status: issue.status,
      details: issue.category + ' · ' + issue.supports + ' residents support this report'
    });
    card.querySelector('[data-link]').href = 'index.php?page=issue&id=' + issue.id;
    list.append(card);
  }
  byId('emptyIssues').hidden = list.childElementCount > 0;
}

setupFilters(showIssues);
showIssues('All');
