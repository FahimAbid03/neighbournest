<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Membership status | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/fahim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/membership.js" defer></script>
</head>
<body data-page="membership">
<main class="public">
  <div class="public-brand">
    <a class="brand" href="index.php?page=index">Neighbour<span>Nest</span></a>
    <span class="tagline">Your neighbourhood, together.</span>
  </div>
  <div class="leaf one" aria-hidden="true"></div>
  <div class="leaf two" aria-hidden="true"></div>
  <section class="public-card">
    <h1 id="requestHeading">Your request is pending</h1>
    <p class="subtitle">Thanks for joining NeighbourNest.</p>
    <section class="feature-strip">
      <h2 id="reviewHeading">Waiting for approval</h2>
      <p id="reviewMessage">Your community administrator will review your name and building details.</p>
      <span class="pill pending" id="status">Pending</span>
    </section>
    <div class="actions">
      <a class="btn" id="editRequest" href="index.php?page=pending-profile">Edit profile</a>
      <a class="btn" id="openFeed" href="index.php?page=feed" hidden>Open community feed</a>
      <button type="button" class="btn secondary small" id="logout">Log out</button>
    </div>
  </section>
</main>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
