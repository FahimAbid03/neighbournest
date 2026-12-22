<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log in | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/fahim.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/login.js" defer></script>
</head>
<body data-page="login">
<main class="public">
  <div class="public-brand">
    <a class="brand" href="index.php?page=index">Neighbour<span>Nest</span></a>
    <span class="tagline">Your neighbourhood, together.</span>
  </div>
  <div class="leaf one" aria-hidden="true"></div>
  <div class="leaf two" aria-hidden="true"></div>
  <section class="public-card">
    <h1>Welcome back</h1>
    <p class="subtitle">Log in to your community account.</p>
    <form id="loginForm" method="post" action="index.php?action=login" novalidate>
      <div class="form-group">
        <label for="email">Email address</label>
        <input id="email" value="<?= htmlspecialchars($rememberedEmail) ?>" name="email" type="email" placeholder="asha@example.com" aria-describedby="emailError">
        <span class="error" id="emailError" aria-live="polite"></span>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="At least 8 characters" aria-describedby="passwordError">
        <span class="error" id="passwordError" aria-live="polite"></span>
      </div>
      <label class="remember"><input type="checkbox" name="remember" <?= $rememberedEmail !== '' ? "checked" : "" ?>> Remember email for 7 days</label>
      <button class="btn" type="submit">Log in</button>
    </form>
    <p class="note">New here? <a href="index.php?page=register">Create an account</a></p>
    <a class="btn secondary small" href="index.php?page=index">Back to home</a>
  </section>
</main>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
