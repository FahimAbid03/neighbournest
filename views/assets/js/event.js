const eventDetails = app.events.find(function (item) {
  return item.id === selectedId() && item.status === 'Published';
});

if (eventDetails) {
  byId('eventDetails').hidden = false;
  setText('eventTitle', eventDetails.title);
  setText('eventTime', eventDetails.time);
  setText('eventLocation', 'Location: ' + eventDetails.location);
  setText('eventDescription', eventDetails.description);
  showRsvp();
  byId('rsvpButton').addEventListener('click', toggleRsvp);
} else {
  byId('missingEvent').hidden = false;
}

function showRsvp() {
  const joined = app.joinedEvents.includes(eventDetails.id);
  setText('rsvpButton', joined ? 'Cancel RSVP' : 'Join event');
  setText('attendees', eventDetails.people + ' neighbours are attending. You can change your RSVP.');
}

function toggleRsvp() {
  react(byId('rsvpButton'), 'rsvp', eventDetails, app.joinedEvents, 'people', showRsvp);
}
