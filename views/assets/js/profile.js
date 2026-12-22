setText('profileName', app.account.name);
setText('profileBuilding', app.account.building + ' · Greenview Community');
const status = app.account.status;
drawBadge(byId('profileStatus'), status[0].toUpperCase() + status.slice(1));

const postsShared = app.posts.filter(function (post) {
  return post.owner;
}).length;
setText('activity', postsShared + ' posts shared · ' + app.joinedEvents.length + ' event RSVPs');
