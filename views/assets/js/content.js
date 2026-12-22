function showContent(filter) {
  const showingServices = filter === 'Services';
  const items = showingServices ? app.services : app.events;
  const type = showingServices ? 'service' : 'event';
  const hiddenStatus = showingServices ? 'Hidden' : 'Cancelled';
  const visibleStatus = showingServices ? 'Active' : 'Published';
  const list = byId('contentList');
  list.replaceChildren();

  byId('addContent').href = 'index.php?page=content-form&type=' + type;
  setText('addContent', 'Add ' + type);

  items.forEach(function (item, index) {
    const card = copyTemplate('contentCard', {
      title: showingServices ? item.name : item.title,
      details: (showingServices ? item.category : item.time) + ' · ' + item.location,
      status: item.status
    });
    card.querySelector('[data-edit]').href = 'index.php?page=content-form&type=' + type + '&id=' + item.id;
    const button = card.querySelector('[data-hide]');
    const hidden = item.status === hiddenStatus;
    button.textContent = hidden ? 'Restore' : showingServices ? 'Hide' : 'Cancel event';
    button.addEventListener('click', async function () {
      const next = hidden ? visibleStatus : hiddenStatus;
      if (!await action('visibility', item.id, next, type)) return;
      item.status = next;
      showMessage('Community content updated.');
      showContent(filter);
    });
    list.append(card);
  });
  byId('emptyContent').hidden = list.childElementCount > 0;
}

setupFilters(showContent);
if (query.get('type') === 'service') {
  document.querySelector('[data-filter="Services"]').click();
} else {
  showContent('Events');
}
