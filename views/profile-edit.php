<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit profile | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/fahim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/profile-edit.js" defer></script>
</head>
<body data-page="profile-edit">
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
        <h1>Manage your account</h1>
      </header>
      <section class="panel form-panel">
        <form id="profileForm" method="post" action="index.php?action=profile-edit" novalidate>
          <div class="form-group">
            <label for="name">Full name</label>
            <input id="name" name="name" type="text" placeholder="Your full name" aria-describedby="nameError">
            <span class="error" id="nameError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="building">Building or block</label>
            <input id="building" name="building" type="text" placeholder="e.g. Block A" aria-describedby="buildingError">
            <span class="error" id="buildingError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" placeholder="asha@example.com" aria-describedby="emailError">
            <span class="error" id="emailError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="currentPassword">Current password</label>
            <input id="currentPassword" name="currentPassword" type="password" placeholder="" aria-describedby="currentPasswordError">
            <span class="error" id="currentPasswordError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="newPassword">New password</label>
            <input id="newPassword" name="newPassword" type="password" placeholder="" aria-describedby="newPasswordError">
            <span class="error" id="newPasswordError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="confirm">Confirm new password</label>
            <input id="confirm" name="confirm" type="password" placeholder="" aria-describedby="confirmError">
            <span class="error" id="confirmError" aria-live="polite"></span>
          </div>
          <p class="note">Leave password fields empty to keep your current password.</p>
          <div class="actions">
            <button class="btn" type="submit">Save changes</button>
            <a class="btn secondary" href="index.php?page=profile">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
