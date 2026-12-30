<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?> | CIPHER</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/extra.css">
  <?php if (isset($stylesheet)): ?>
    <link rel="stylesheet" href="css/<?= h($stylesheet) ?>.css">
  <?php endif; ?>
</head>
<body>
<header class="site-header">
  <div class="container row">
    <div class="header-left">
      <a class="brand" href="index.php">CIPHER</a>
      <nav class="site-nav" aria-label="Main">
        <?php if (!$user) { ?>
          <a href="guest.php">Guest lab</a>
        <?php } ?>
        <a href="<?= page('missions') ?>">Missions</a>
        <a href="blackmarket.html">Black Market</a>
        <a href="<?= page('leaderboard') ?>">Leaderboard</a>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
          <a href="<?= page('dashboard') ?>">Dashboard</a>
          <a href="<?= page('agents') ?>">Agents</a>
        <?php endif; ?>
        <?php if ($user): ?>
          <a href="<?= page('logs') ?>">Logs</a>
          <a href="<?= page('profile') ?>">Profile</a>
        <?php endif; ?>
      </nav>
    </div>
    <?php if ($user): ?>
      <form method="post" action="logout.php">
        <?= h($user['codename']) ?>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <button class="btn">Log out</button>
      </form>
    <?php else: ?>
      <a href="<?= page('login') ?>">Log in</a>
    <?php endif; ?>
  </div>
</header>
