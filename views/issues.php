<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community Pulse | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tanjim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/issues.js" defer></script>
</head>
<body data-page="issues">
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
        <h1>Community Pulse</h1>
        <p class="muted">Track local concerns and follow their progress.</p>
      </header>

      <div class="cards three">
        <section class="panel compact"><div class="stat" id="openCount"></div><p class="muted">Open issues</p></section>
        <section class="panel compact"><div class="stat" id="progressCount"></div><p class="muted">In progress</p></section>
        <section class="panel compact"><div class="stat" id="resolvedCount"></div><p class="muted">Resolved issues</p></section>
      </div>
      <div class="flex-between">
        <div class="filter-row" aria-label="Filters">
          <button class="filter active" type="button" data-filter="All" aria-pressed="true">All</button>
          <button class="filter" type="button" data-filter="Open" aria-pressed="false">Open</button>
          <button class="filter" type="button" data-filter="In progress" aria-pressed="false">In progress</button>
          <button class="filter" type="button" data-filter="Resolved" aria-pressed="false">Resolved</button>
        </div>
        <a class="btn small" href="index.php?page=issue-form">Report an issue</a>
      </div>
      <div id="issuesList"></div>
      <p class="empty" id="emptyIssues" hidden>No issues in this category.</p>
      <template id="issueCard">
        <article class="panel">
          <div class="flex-between"><h2 data-value="title"></h2><span class="pill" data-value="status"></span></div>
          <p class="meta" data-value="details"></p>
          <a class="btn small secondary" data-link="issue">View progress</a>
        </article>
      </template>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
