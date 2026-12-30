<?php require __DIR__ . '/../includes/header.php'; ?>
<main class="container page">
  <h1>Guest lab</h1>
  <p class="muted">Explore CIPHER before registering. Practice and quiz results are not saved and earn no XP or coins.</p>
  <nav class="subnav-links subbar section" aria-label="Guest activities">
    <a href="guest.php">Interactive tutorial</a>
    <a href="guest.php?section=practice">Practice sandbox</a>
    <a href="guest.php?section=quiz">Skill assessment</a>
  </nav>
  <?php if ($error !== '') { ?>
    <p class="alert alert-error" role="alert"><?php echo h($error); ?></p>
  <?php } ?>
  <?php if ($section === 'tutorial') { ?>
    <section class="panel">
      <div id="tourSteps">
        <article>
          <span class="mono muted small">STEP 1 OF 3</span>
          <h2>Pick a mission</h2>
          <p>Each mission has a code, difficulty and reward. Open this sample listing to see what they mean.</p>
          <details class="info-card">
            <summary>DEMO-01 · Pattern finder <span class="badge badge-easy">Easy</span></summary>
            <p>Search for the code or title in Missions. Try the Easy filter first. The reward columns show what an agent earns for a first solve.</p>
          </details>
        </article>
        <article>
          <span class="mono muted small">STEP 2 OF 3</span>
          <h2>Read the prompt and reveal a hint</h2>
          <p>A mission can include data to inspect. Here the goal is to find the repeating pair.</p>
          <div class="code-block">RED BLUE RED BLUE RED BLUE</div>
          <details class="section">
            <summary>Show sample hint</summary>
            <p>Group adjacent words in pairs. The same pair appears three times.</p>
          </details>
        </article>
        <article>
          <span class="mono muted small">STEP 3 OF 3</span>
          <h2>Track a first solve</h2>
          <p>Agents submit case-sensitive answers. An incorrect attempt appears in My activity. A correct answer earns the listed rewards once.</p>
          <details class="info-card">
            <summary>What happens if I solve it twice?</summary>
            <p>The mission stays solved. Your XP and coins stay the same. Compare your XP with other agents on the leaderboard.</p>
          </details>
        </article>
      </div>
      <div class="section" id="tourControls" hidden>
        <button type="button" class="btn" id="previousStep">Back</button>
        <button type="button" class="btn btn-primary" id="nextStep">Next</button>
        <a class="btn btn-primary" id="startPractice" href="guest.php?section=practice">Try a challenge</a>
      </div>
    </section>
    <script src="js/tutorial.js"></script>
  <?php } elseif ($section === 'practice') { ?>
    <section class="panel">
      <h2>Practice sandbox</h2>
      <div class="filters">
        <?php foreach ($challenges as $id => $item) { ?>
          <a class="btn" href="guest.php?section=practice&amp;challenge=<?php echo rawurlencode($id); ?>"><?php echo h($item['title']); ?></a>
        <?php } ?>
      </div>
      <h3><?php echo h($challenge['title']); ?></h3>
      <p class="code-block"><?php echo h($challenge['prompt']); ?></p>
      <details>
        <summary>Show hint</summary>
        <p><?php echo h($challenge['hint']); ?></p>
      </details>
      <?php if ($result) { ?>
        <p class="alert alert-info section" role="status"><?php echo h($result); ?></p>
        <a class="btn btn-primary" href="guest.php?section=quiz">Assess my skills</a>
      <?php } else { ?>
        <form class="section" method="post" autocomplete="off">
          <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
          <label for="practiceAnswer">Your answer</label>
          <div class="answer-row">
            <input class="form-control" id="practiceAnswer" name="answer" maxlength="32" required>
            <button class="btn btn-primary">Check answer</button>
          </div>
        </form>
      <?php } ?>
    </section>
  <?php } else { ?>
    <section class="panel">
      <h2>Skill assessment</h2>
      <?php if ($result) { ?>
        <p role="status">Score: <?php echo $result['score']; ?> / <?php echo count($questions); ?> · Recommended difficulty: <strong><?php echo h($result['difficulty']); ?></strong></p>
        <p><?php echo h($result['advice']); ?></p>
        <a class="btn btn-primary" href="<?php echo page('missions'); ?>">Browse missions</a>
        <a class="btn" href="guest.php?section=quiz">Retake quiz</a>
      <?php } else { ?>
        <p>Choose one option per question to find your starting difficulty.</p>
        <form method="post">
          <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
          <?php foreach ($questions as $index => $question) { ?>
            <fieldset class="info-card filters">
              <legend><?php echo $index + 1; ?>. <?php echo h($question['prompt']); ?></legend>
              <?php foreach ($question['options'] as $number => $option) { ?>
                <label><input type="radio" name="responses[<?php echo $index; ?>]" value="<?php echo $number; ?>" required> <?php echo h($option); ?></label>
              <?php } ?>
            </fieldset>
          <?php } ?>
          <button class="btn btn-primary">Get recommendation</button>
        </form>
      <?php } ?>
    </section>
  <?php } ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
