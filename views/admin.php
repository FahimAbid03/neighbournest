<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin overview | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/shorme.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/admin.js" defer></script>
</head>
<body data-page="admin">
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
        <a class="nav-link active" href="index.php?page=admin" aria-current="page">Overview</a>
        <a class="nav-link" href="index.php?page=members">Memberships</a>
        <a class="nav-link" href="index.php?page=moderation">Moderation</a>
        <a class="nav-link" href="index.php?page=admin-issues">Issue management</a>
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
        <h1>Community overview</h1>
        <p class="muted">Your dashboard for keeping the neighbourhood connected.</p>
      </header>

      <div class="cards three">
        <section class="panel compact"><div class="stat" id="memberCount"></div><p class="muted">Pending memberships</p></section>
        <section class="panel compact"><div class="stat" id="reportCount"></div><p class="muted">Flagged posts</p></section>
        <section class="panel compact"><div class="stat" id="issueCount"></div><p class="muted">Unresolved issues</p></section>
      </div>
      <div class="cards admin-cards">
        <section class="panel">
          <h2>Today's priorities</h2>
          <p>Review membership requests, check flagged posts and update local issues.</p>
          <a class="btn small" href="index.php?page=members">Review memberships</a>
        </section>
        <section class="panel">
          <h2>Community content</h2>
          <p id="contentSummary"></p>
          <a class="btn small" href="index.php?page=content">Manage content</a>
        </section>
      </div>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
