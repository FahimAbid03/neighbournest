<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/fahim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/register.js" defer></script>
</head>
<body data-page="register">
<main class="public">
  <div class="public-brand">
    <a class="brand" href="index.php?page=index">Neighbour<span>Nest</span></a>
    <span class="tagline">Your neighbourhood, together.</span>
  </div>
  <div class="leaf one" aria-hidden="true"></div>
  <div class="leaf two" aria-hidden="true"></div>
  <section class="public-card">
    <h1>Join NeighbourNest</h1>
    <p class="subtitle">Create your resident account.</p>
    <form id="registerForm" method="post" action="index.php?action=register" novalidate>
      <div class="form-group">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" placeholder="Your full name" aria-describedby="nameError">
        <span class="error" id="nameError" aria-live="polite"></span>
      </div>
      <div class="form-group">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" placeholder="asha@example.com" aria-describedby="emailError">
        <span class="error" id="emailError" aria-live="polite"></span>
      </div>
      <div class="form-group">
        <label for="building">Building or block</label>
        <input id="building" name="building" type="text" placeholder="e.g. Block A" aria-describedby="buildingError">
        <span class="error" id="buildingError" aria-live="polite"></span>
      </div>
      <div class="two">
        <div class="form-group">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="At least 8 characters" aria-describedby="passwordError">
          <span class="error" id="passwordError" aria-live="polite"></span>
        </div>
        <div class="form-group">
          <label for="confirm">Confirm password</label>
          <input id="confirm" name="confirm" type="password" placeholder="Repeat password" aria-describedby="confirmError">
          <span class="error" id="confirmError" aria-live="polite"></span>
        </div>
      </div>
      <button class="btn" type="submit">Request to join</button>
    </form>
    <p class="note">An administrator will review your request. <a href="index.php?page=login">Already registered?</a></p>
  </section>
</main>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
