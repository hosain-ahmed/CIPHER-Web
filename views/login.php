<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CIPHER Agent Sign In</title>
  <link rel="stylesheet" href="css/login.css">
</head>
<body>

  <main class="card">

    <div class="card-header">
      <a href="index.php">CIPHER v4.2.0</a>
      <small>AGENT AUTHENTICATION</small>
    </div>

    <div class="card-body">
      <h1>Agent Sign In</h1>
      <?php if ($registered) { ?>
        <p class="info-box" role="status">Account created. Sign in below.</p>
      <?php } ?>
      <?php if ($error !== '') { ?>
      <div class="alert" id="errorBox" role="alert">
        <button class="close-btn" type="button" aria-label="Dismiss">×</button>
        <?php echo h($error); ?>
      </div>
      <?php } ?>

      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">

        <div class="form-group">
          <label for="codenameInput"><span>CODENAME</span><small>ASCII_ID</small></label>
          <input type="text" id="codenameInput" name="codename" value="<?php echo h($codename); ?>" placeholder="Enter codename" autocomplete="username" required>
        </div>

        <div class="form-group">
          <label for="passInput">PASSWORD</label>
          <div class="input-box">
            <input type="password" id="passInput" name="password" placeholder="Enter password" autocomplete="current-password" required>
            <button class="eye-icon" type="button" aria-label="Show password" aria-pressed="false">👁</button>
          </div>
        </div>

        <div class="options">
          <a href="forgot.html">Forgot Password?</a>
        </div>

        <button type="submit" class="btn">Log In to CIPHER</button>
      </form>

      <div class="info-box">
        <a href="<?php echo page('missions'); ?>">Browse missions</a>
      </div>
    </div>

    <div class="card-footer">
      <span>New? <a href="register.php">Register</a></span>
      <span>RULES • STATUS</span>
    </div>

  </main>

<script src="js/login.js"></script>

</body>
</html>
