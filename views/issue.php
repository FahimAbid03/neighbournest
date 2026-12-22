<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Issue details | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tanjim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/issue.js" defer></script>
</head>
<body data-page="issue">
<div class="app-shell">
  <header class="topbar">
    <a class="brand" href="index.php?page=feed">Neighbour<span>Nest</span></a>
    <span class="community">Greenview Community</span>
    <form class="header-search" action="index.php" method="get">
      <input type="hidden" name="page" value="feed">
      <input class="top-search" name="q" type="search" aria-label="Search community posts" placeholder="Search community posts">
      <button class="btn small secondary" type="submit">Search</button>
    </form>
    <span class="user"><?= htmlspecialchars($user["name"]) ?></span>
  </header>
  <div class="layout">
    <aside class="sidebar">
      <nav aria-label="Main navigation">
        <a class="nav-link" href="index.php?page=feed">Feed</a>
        <a class="nav-link" href="index.php?page=help">Help &amp; sharing</a>
        <a class="nav-link" href="index.php?page=events">Events</a>
        <a class="nav-link active" href="index.php?page=issues" aria-current="page">Community Pulse</a>
        <a class="nav-link" href="index.php?page=services">Local services</a>
        <a class="nav-link" href="index.php?page=profile">Profile</a>
      </nav>
      <div class="sidebar-bottom">
        <span>Greenview, Dhaka</span>
        <button type="button" class="btn secondary small" id="logout">Log out</button>
        <?php if ($admin): ?><a href="index.php?page=admin">Admin dashboard</a><?php endif; ?>
      </div>
    </aside>
    <main class="main">
      <header class="page-title">
        <h1>Issue details</h1>
      </header>

      <p class="empty" id="missingIssue" hidden>Issue not found.</p>
      <div id="issueDetails" hidden>
        <section class="panel">
          <h2 id="issueTitle"></h2>
          <p id="issueDescription"></p>
          <p class="meta" id="issueLocation"></p>
          <div class="flex-between">
            <span class="pill" id="issueStatus"></span>
            <button class="btn small secondary" id="supportButton" type="button">Support issue</button>
          </div>
        </section>
        <section class="panel">
          <h2>Progress updates</h2>
          <ul class="timeline" id="issueUpdates"></ul>
          <template id="updateItem"><li class="timeline-item"></li></template>
          <p class="note">Administrators update the issue status.</p>
        </section>
      </div>
      <div class="actions"><a class="btn secondary" href="index.php?page=issues">Back to Community Pulse</a></div>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
