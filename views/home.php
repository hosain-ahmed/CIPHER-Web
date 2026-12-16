<?php require __DIR__ . '/../includes/header.php'; ?>
<main>
  <!-- Hero Section -->
  <div class="hero">
    <div class="hero-text">
      <h1>A little curiosity.<br>A good challenge.</h1>
      <p>Crack ciphers, untangle binary messages, and solve problems that make you think.</p>
      <?php if (!$user): ?>
      <a id="heroPrimary" class="btn btn-primary" href="<?= page('register') ?>">Create an account</a>
      <?php endif; ?>
      <a class="btn" href="<?= page('missions') ?>">Explore missions</a>
    </div>

    <div class="hero-card">
      <span class="tag">Cryptography · Easy</span>
      <small>Sample Mission</small>
      <h2>A first challenge</h2>
      <p>A simple encrypted payload awaits analysis.</p>

      <div class="code-box">KHOOR ZRUOG</div>

      <div class="sample-meta">
        <span>One small shift. What does it say?</span>
        <span>50 XP</span>
      </div>
    </div>
  </div>

  <!-- 3 Steps Features -->
  <div class="features">
    <div class="feature-item">
      <p><span class="feature-num">01</span> <strong>Solve challenges</strong></p>

      <p>Decrypt ciphers, analyze network traffic, and solve algorithmic logic puzzles.</p>
    </div>
    <div class="feature-item">
      <p><span class="feature-num">02</span> <strong>Earn XP and coins</strong></p>
      <p>Gain experience points to advance your rank and earn coins for tactical tools.</p>
    </div>
    <div class="feature-item">
      <p><span class="feature-num">03</span> <strong>Climb the leaderboard</strong></p>
      <p>Compare your problem-solving speed and accuracy with peers.</p>
    </div>
  </div>

  <!-- Missions Table Section -->
  <div class="missions-section">
    <h2>A few missions to get you started</h2>
    <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">TITLE</th>
          <th scope="col">CATEGORY</th>
          <th scope="col">DIFFICULTY</th>
          <th scope="col">REWARDS</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$missions): ?>
          <tr><td colspan="5">No missions available yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($missions as $mission): ?>
          <?php $url = page('mission') . '?id=' . rawurlencode($mission['code']); ?>
          <tr>
            <td><a href="<?= h($url) ?>"><?= h($mission['code']) ?></a></td>
            <td><a href="<?= h($url) ?>"><?= h($mission['title']) ?></a></td>
            <td><?= h($mission['category']) ?></td>
            <td><span class="badge badge-<?= h($mission['difficulty']) ?>"><?= h(ucfirst($mission['difficulty'])) ?></span></td>
            <td><?= (int) $mission['xp'] ?> XP · <?= (int) $mission['coins'] ?> Coins</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
