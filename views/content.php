<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage events and services | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/shorme.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/content.js" defer></script>
</head>
<body data-page="content">
<div class="app-shell">
  <header class="topbar">
    <a class="brand" href="index.php?page=admin">Neighbour<span>Nest</span></a>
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
        <a class="nav-link" href="index.php?page=admin">Overview</a>
        <a class="nav-link" href="index.php?page=members">Memberships</a>
        <a class="nav-link" href="index.php?page=moderation">Moderation</a>
        <a class="nav-link" href="index.php?page=admin-issues">Issue management</a>
        <a class="nav-link active" href="index.php?page=content" aria-current="page">Events &amp; services</a>
        <a class="nav-link" href="index.php?page=profile">Profile</a>
      </nav>
      <div class="sidebar-bottom">
        <span>Greenview, Dhaka</span>
        <button type="button" class="btn secondary small" id="logout">Log out</button>
        <a href="index.php?page=feed">Community feed</a>
      </div>
    </aside>
    <main class="main">
      <header class="page-title">
        <h1>Community content</h1>
        <p class="muted">Manage local events and the service directory.</p>
      </header>

      <div class="flex-between">
        <div class="filter-row" aria-label="Filters">
          <button class="filter active" type="button" data-filter="Events" aria-pressed="true">Events</button>
          <button class="filter" type="button" data-filter="Services" aria-pressed="false">Services</button>
        </div>
        <a class="btn small" id="addContent" href="index.php?page=content-form&type=event">Add event</a>
      </div>
      <div id="contentList"></div>
      <p class="empty" id="emptyContent" hidden>No entries to show.</p>
      <template id="contentCard">
        <article class="panel flex-between">
          <div>
            <h2 data-value="title"></h2>
            <p class="meta" data-value="details"></p>
            <span class="pill" data-value="status"></span>
          </div>
          <div class="row-actions">
            <a class="btn small secondary" data-edit>Edit</a>
            <button class="btn small secondary" type="button" data-hide></button>
          </div>
        </article>
      </template>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
