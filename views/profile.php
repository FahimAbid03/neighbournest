<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/fahim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/profile.js" defer></script>
</head>
<body data-page="profile">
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
        <a class="nav-link" href="index.php?page=issues">Community Pulse</a>
        <a class="nav-link" href="index.php?page=services">Local services</a>
        <a class="nav-link active" href="index.php?page=profile" aria-current="page">Profile</a>
      </nav>
      <div class="sidebar-bottom">
        <span>Greenview, Dhaka</span>
        <button type="button" class="btn secondary small" id="logout">Log out</button>
        <?php if ($admin): ?><a href="index.php?page=admin">Admin dashboard</a><?php endif; ?>
      </div>
    </aside>
    <main class="main">
      <header class="page-title">
        <h1>Your community profile</h1>
      </header>

      <section class="panel flex-between">
        <div>
          <h2 id="profileName"></h2>
          <p id="profileBuilding"></p>
          <p>Joined this community as a resident.</p>
          <span class="pill" id="profileStatus"></span>
        </div>
        <a class="btn small" href="index.php?page=profile-edit">Edit profile</a>
      </section>
      <div class="cards profile-cards">
        <section class="panel"><h2>Your activity</h2><p id="activity"></p></section>
        <section class="panel"><h2>Account privacy</h2><p>Your email is private. You can edit your building label from your profile.</p></section>
      </div>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
