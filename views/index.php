<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/fahim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/index.js" defer></script>
</head>
<body data-page="index">
<main class="public">
  <div class="public-brand">
    <a class="brand" href="index.php?page=index">Neighbour<span>Nest</span></a>
    <span class="tagline">Your neighbourhood, together.</span>
  </div>
  <div class="leaf one" aria-hidden="true"></div>
  <div class="leaf two" aria-hidden="true"></div>
  <section class="public-card">
    <div class="eyebrow">Welcome to your community</div>
    <h1>A little closer to home.</h1>
    <p class="subtitle">A private space for your local community.</p>
    <h2>Meet. Share. Help.</h2>
    <p class="subtitle">Stay connected with neighbours, share useful updates and make everyday community life easier.</p>
    <div class="actions vertical">
      <a class="btn wide" href="index.php?page=register">Join the community</a>
      <a class="btn secondary wide" href="index.php?page=login">Log in</a>
    </div>
    <div class="feature-strip">
      <strong>Built around your neighbourhood</strong>
      <small>Local updates · Shared help · Events · Community Pulse</small>
    </div>
  </section>
</main>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
