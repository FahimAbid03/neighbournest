<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Issue management | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tanjim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/admin-issues.js" defer></script>
</head>
<body data-page="admin-issues">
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
        <a class="nav-link active" href="index.php?page=admin-issues" aria-current="page">Issue management</a>
        <a class="nav-link" href="index.php?page=content">Events &amp; services</a>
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
        <h1>Manage community issues</h1>
      </header>

      <div id="issuesList"></div>
      <template id="issueCard">
        <article class="panel flex-between">
          <div>
            <h2 data-value="title"></h2>
            <p class="meta" data-value="details"></p>
            <span class="pill" data-value="status"></span>
          </div>
          <a class="btn small" data-link="issue-edit">Update issue</a>
        </article>
      </template>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
