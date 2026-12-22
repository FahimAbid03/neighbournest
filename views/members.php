<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Memberships | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/shorme.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/members.js" defer></script>
</head>
<body data-page="members">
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
        <a class="nav-link active" href="index.php?page=members" aria-current="page">Memberships</a>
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
        <h1>Welcome new neighbours</h1>
        <p class="muted">Review membership requests for Greenview Community.</p>
      </header>

      <div class="filter-row" aria-label="Filters">
        <button class="filter active" type="button" data-filter="All" aria-pressed="true">All</button>
        <button class="filter" type="button" data-filter="Pending" aria-pressed="false">Pending</button>
        <button class="filter" type="button" data-filter="Approved" aria-pressed="false">Approved</button>
        <button class="filter" type="button" data-filter="Rejected" aria-pressed="false">Rejected</button>
      </div>
      <section class="panel">
        <div class="table-wrap">
          <table>
            <thead><tr><th scope="col">Resident</th><th scope="col">Building</th><th scope="col">Status</th><th scope="col">Review request</th></tr></thead>
            <tbody id="membersList"></tbody>
          </table>
        </div>
        <p class="empty" id="emptyMembers" hidden>No members in this category.</p>
        <p class="note">Approval grants access to this community only.</p>
      </section>
      <template id="memberRow">
        <tr>
          <td data-value="name"></td>
          <td data-value="building"></td>
          <td><span class="pill" data-value="status"></span></td>
          <td>
            <button class="btn small" type="button" data-review="Approved">Approve</button>
            <button class="btn small secondary" type="button" data-review="Rejected">Reject</button>
            <span data-reviewed hidden>Reviewed</span>
          </td>
        </tr>
      </template>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
