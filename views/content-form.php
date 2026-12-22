<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add or edit community content | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/shorme.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/content-form.js" defer></script>
</head>
<body data-page="content-form">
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
        <h1>Add community content</h1>
      </header>
      <section class="panel form-panel">
        <div class="filter-row" id="typeTabs">
          <a class="btn small secondary" href="index.php?page=content-form&type=event" id="eventTab">Event</a>
          <a class="btn small secondary" href="index.php?page=content-form&type=service" id="serviceTab">Service</a>
        </div>
        <form id="contentForm" method="post" action="index.php?action=content" novalidate>
          <div class="form-group">
            <label for="title">Event title</label>
            <input id="title" name="title" type="text" placeholder="Enter a title" aria-describedby="titleError">
            <span class="error" id="titleError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="details">Date and time</label>
            <input id="details" name="details" type="text" placeholder="Friday · 4:00 PM" aria-describedby="detailsError">
            <span class="error" id="detailsError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="location">Location</label>
            <input id="location" name="location" type="text" placeholder="Enter a location" aria-describedby="locationError">
            <span class="error" id="locationError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Add useful details" aria-describedby="descriptionError"></textarea>
            <span class="error" id="descriptionError" aria-live="polite"></span>
          </div>
          <div class="actions">
            <button class="btn" type="submit">Save content</button>
            <a class="btn secondary" href="index.php?page=content">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
