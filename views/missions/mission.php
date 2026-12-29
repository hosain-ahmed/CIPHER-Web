<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <div class="subbar row">
    <a href="missions.php">&larr; Back to Missions</a>
  </div>
  <?php if (!$mission) { ?>
    <p class="alert alert-error" id="missionError">Mission not found or no longer available.</p>
  <?php } else { ?>
    <article id="missionBody">
      <h1 id="mTitle"><?php echo h($mission['code'] . ': ' . $mission['title']); ?></h1>
      <p class="muted" id="mMeta">
        <?php echo h($mission['category']); ?> · <?php echo h(ucfirst($mission['difficulty'])); ?> ·
        <?php echo (int) $mission['xp']; ?> XP · <?php echo (int) $mission['coins']; ?> Coins
      </p>
      <p class="mission-desc" id="mDesc"><?php echo nl2br(h($mission['description'])); ?></p>
      <?php if ($mission['payload'] !== null && $mission['payload'] !== '') { ?>
        <div class="code-block" id="mPayload"><?php echo h($mission['payload']); ?></div>
      <?php } ?>
      <?php if ($mission['hint'] !== null && $mission['hint'] !== '') { ?>
        <div class="section">
          <button class="btn" id="btnHint" type="button" aria-controls="mHint" aria-expanded="false">Show hint</button>
          <div class="alert alert-info hint-box" id="mHint" hidden><?php echo h($mission['hint']); ?></div>
        </div>
      <?php } ?>
      <?php if (!$user) { ?>
        <p class="section"><a href="<?php echo page('login'); ?>">Log in as an agent</a> to submit an answer.</p>
      <?php } elseif (isAgent($user) && $solved) { ?>
        <p class="section status-solved">✓ SOLVED</p>
      <?php } elseif (isAgent($user)) { ?>
        <form class="section" id="answerForm" method="post" action="submit-answer.php" autocomplete="off">
          <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
          <input type="hidden" name="code" value="<?php echo h($mission['code']); ?>">
          <div class="form-group">
            <label for="answer">Your answer (case-sensitive):</label>
            <div class="answer-row">
              <input class="form-control" id="answer" name="answer" maxlength="200" required>
              <button class="btn btn-primary" type="submit">Submit answer</button>
            </div>
          </div>
        </form>
        <p id="result" role="status" hidden></p>
      <?php } ?>
      <?php if ($user && $user['role'] === 'admin') { ?>
        <section class="panel section">
          <div class="mono muted small-text">ADMIN</div>
          <p>Archiving hides the mission but keeps existing solves and rewards.</p>
          <form action="archive.php" method="post" class="row">
            <a class="btn" id="btnEdit" href="create.php?id=<?php echo rawurlencode($mission['code']); ?>">Edit mission</a>
            <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
            <input type="hidden" name="code" value="<?php echo h($mission['code']); ?>">
            <button class="btn" type="submit" id="btnArchive">Archive mission</button>
          </form>
        </section>
      <?php } ?>
    </article>
  <?php } ?>
</main>
<script src="js/missionfiles/details.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
