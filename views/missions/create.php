<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <div class="subbar row"><a href="missions.php">&larr; Back to Missions</a></div>
  <section class="panel">
    <h1><?php echo h($title); ?></h1>
    <?php if ($error !== '') { ?>
      <p class="alert alert-error" id="createMsg" role="alert"><?php echo h($error); ?></p>
    <?php } ?>
    <form id="createForm" method="post" autocomplete="off">
      <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
      <div class="form-group">
        <label for="fTitle">Title</label>
        <input class="form-control" id="fTitle" name="title" maxlength="120" required value="<?php echo h($mission['title']); ?>">
      </div>
      <div class="form-group">
        <label for="fMissionId">Mission ID</label>
        <input class="form-control" id="fMissionId" name="code" maxlength="20" placeholder="e.g. C-106" required
               value="<?php echo h($mission['code']); ?>" <?php if ($editing) { echo 'readonly'; } ?>>
      </div>
      <div class="form-group">
        <label for="fSubtitle">Subtitle</label>
        <input class="form-control" id="fSubtitle" name="subtitle" maxlength="120" value="<?php echo h($mission['subtitle']); ?>">
      </div>
      <div class="form-group">
        <label for="fCategory">Category</label>
        <select class="form-control" id="fCategory" name="category" required>
          <?php foreach ($categories as $category) { ?>
            <option <?php if ($mission['category'] === $category) { echo 'selected'; } ?>><?php echo h($category); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="fDifficulty">Difficulty</label>
        <select class="form-control" id="fDifficulty" name="difficulty" required>
          <?php foreach ($difficulties as $difficulty) { ?>
            <option value="<?php echo h($difficulty); ?>" <?php if ($mission['difficulty'] === $difficulty) { echo 'selected'; } ?>><?php echo h(ucfirst($difficulty)); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="fXp">XP reward</label>
        <input class="form-control" id="fXp" name="xp" type="number" min="0" max="2147483647" required value="<?php echo h($mission['xp']); ?>">
      </div>
      <div class="form-group">
        <label for="fCoins">Coin reward</label>
        <input class="form-control" id="fCoins" name="coins" type="number" min="0" max="2147483647" required value="<?php echo h($mission['coins']); ?>">
      </div>
      <div class="form-group">
        <label for="fDesc">Description</label>
        <textarea class="form-control" id="fDesc" name="description" rows="5" required><?php echo h($mission['description']); ?></textarea>
      </div>
      <div class="form-group">
        <label for="fPayload">Challenge payload</label>
        <textarea class="form-control" id="fPayload" name="payload" rows="4"><?php echo h((string) $mission['payload']); ?></textarea>
      </div>
      <div class="form-group">
        <label for="fHint">Hint</label>
        <input class="form-control" id="fHint" name="hint" maxlength="200" value="<?php echo h((string) $mission['hint']); ?>">
      </div>
      <div class="form-group">
        <label for="fAnswer">Expected answer (case-sensitive)</label>
        <input class="form-control" id="fAnswer" name="answer" maxlength="200" <?php if (!$editing) { echo 'required'; } ?>>
        <?php if ($editing) { ?>
          <p class="muted small-text">Leave blank to keep the current answer. Re-enter any replacement after a validation error.</p>
        <?php } ?>
      </div>
      <div class="row section">
        <button class="btn btn-primary" id="btnSubmit" type="submit"><?php echo h($buttonText); ?></button>
        <a class="btn" href="missions.php">Cancel</a>
      </div>
    </form>
  </section>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
