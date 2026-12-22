<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update issue | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tanjim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/issue-edit.js" defer></script>
</head>
<body data-page="issue-edit">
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
        <h1>Update community issue</h1>
      </header>

      <p class="empty" id="missingIssue" hidden>Issue not found.</p>
      <section class="panel form-panel" id="issueEditor" hidden>
        <h2 id="issueTitle"></h2>
        <form id="issueEditForm" method="post" action="index.php?action=issue-update" novalidate>
          <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" aria-describedby="statusError">
              <option value="">Select status</option>
              <option>Open</option>
              <option>In progress</option>
              <option>Resolved</option>
            </select>
            <span class="error" id="statusError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="progress">Progress note</label>
            <textarea id="progress" name="progress" placeholder="Write a clear update for residents" aria-describedby="progressError"></textarea>
            <span class="error" id="progressError" aria-live="polite"></span>
          </div>
          <div class="actions">
            <button class="btn" type="submit">Save update</button>
            <a class="btn secondary" href="index.php?page=admin-issues">Cancel</a>
          </div>
        </form>
        <p class="note">The update appears in the resident timeline.</p>
      </section>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
