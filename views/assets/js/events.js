function showEvents(filter) {
  const list = byId('eventsList');
  list.replaceChildren();
  for (const event of app.events) {
    if (event.status !== 'Published') continue;
    if (filter === 'My RSVPs' && !app.joinedEvents.includes(event.id)) continue;
    const card = copyTemplate('eventCard', {
      title: event.title,
      details: event.time + ' · ' + event.location,
      description: event.description,
      people: event.people + ' neighbours going'
    });
    card.querySelector('[data-link]').href = 'index.php?page=event&id=' + event.id;
    list.append(card);
  }
  byId('emptyEvents').hidden = list.childElementCount > 0;
}

setupFilters(showEvents);
showEvents('All');
