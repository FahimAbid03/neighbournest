function showMembers(filter) {
  const list = byId('membersList');
  list.replaceChildren();

  for (const member of app.members) {
    if (filter !== 'All' && member.status !== filter) continue;
    const row = copyTemplate('memberRow', {
      name: member.name,
      building: member.building,
      status: member.status
    });
    const pending = member.status === 'Pending';
    row.querySelector('[data-reviewed]').hidden = pending;
    for (const button of row.querySelectorAll('[data-review]')) {
      button.hidden = !pending;
      button.addEventListener('click', async function () {
        if (!await action('review', member.id, button.dataset.review)) return;
        member.status = button.dataset.review;
        showMessage(member.name + ': ' + member.status + '.');
        showMembers(filter);
      });
    }
    list.append(row);
  }
  byId('emptyMembers').hidden = list.childElementCount > 0;
}

setupFilters(showMembers);
showMembers('All');
