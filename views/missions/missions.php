<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <section class="panel row">
    <div>
      <div class="mono muted small">CIPHER // DIRECTORY</div>
      <h1>Missions</h1>
      <p>Choose a challenge to see its details and rewards.</p>
    </div>
    <?php if (isAgent($user)) { ?>
      <div class="agent-stats mono small" id="agentStats">
        <span>AGENT: <b><?php echo h($user['codename']); ?></b></span>
        <span>XP: <?php echo (int) $user['xp']; ?></span>
        <span>COINS: <?php echo (int) $user['coins']; ?></span>
        <span>SOLVED: <b><?php echo count($solvedCodes); ?> / <?php echo count($missions); ?></b></span>
      </div>
    <?php } ?>
  </section>
  <section class="panel section">
    <div class="filters">
      <input class="form-control search-field" id="fSearch" aria-label="Search missions" type="search" placeholder="Search by title or ID...">
      <select class="form-control" id="fCategory" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $category) { ?>
          <option><?php echo h($category); ?></option>
        <?php } ?>
      </select>
      <select class="form-control" id="fDifficulty" aria-label="Filter by difficulty">
        <option value="">All Difficulties</option>
        <option value="easy">Easy</option><option value="medium">Medium</option><option value="hard">Hard</option>
      </select>
      <?php if (isAgent($user)) { ?>
        <select class="form-control" id="fStatus" aria-label="Filter by status">
          <option value="">All Status</option>
          <option value="solved">Solved</option><option value="unsolved">Unsolved</option>
        </select>
      <?php } ?>
      <button class="btn" id="btnReset">Reset</button>
      <?php if ($user && $user['role'] === 'admin') { ?>
        <a class="btn btn-primary" id="btnCreate" href="create.php">+ Create Mission</a>
      <?php } ?>
    </div>
  </section>
  <div class="table-wrap section">
    <table class="data-table">
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Challenge title</th>
          <th scope="col">Category</th>
          <th scope="col">Difficulty</th>
          <th scope="col" class="num">XP</th>
          <th scope="col" class="num">Coins</th>
          <th scope="col"><?php if (isAgent($user)) { echo 'Status'; } else { echo 'Action'; } ?></th>
        </tr>
      </thead>
      <tbody id="missionRows">
        <?php if (!$missions) { ?>
          <tr><td colspan="7" class="muted">No missions available yet.</td></tr>
        <?php } ?>
        <?php foreach ($missions as $mission) { ?>
          <?php
          $url = 'mission.php?id=' . rawurlencode($mission['code']);
          $status = '';
          if (isAgent($user)) {
              $status = 'unsolved';
              if (in_array($mission['code'], $solvedCodes, true)) {
                  $status = 'solved';
              }
          }
          ?>
          <tr data-status="<?php echo $status; ?>" data-difficulty="<?php echo h($mission['difficulty']); ?>">
            <td class="mono"><a href="<?php echo h($url); ?>"><?php echo h($mission['code']); ?></a></td>
            <td>
              <a class="title-link" href="<?php echo h($url); ?>"><?php echo h($mission['title']); ?></a>
              <span class="secondary-text mono"><?php echo h($mission['subtitle']); ?></span>
            </td>
            <td><?php echo h($mission['category']); ?></td>
            <td><span class="badge badge-<?php echo h($mission['difficulty']); ?>"><?php echo h(strtoupper($mission['difficulty'])); ?></span></td>
            <td class="num"><?php echo (int) $mission['xp']; ?></td>
            <td class="num text-negative"><?php echo (int) $mission['coins']; ?></td>
            <td>
              <?php if ($status === 'solved') { ?>
                <span class="status-solved">✓ SOLVED</span>
              <?php } elseif ($status === 'unsolved') { ?>
                <a class="btn btn-solve" href="<?php echo h($url); ?>">Solve &rarr;</a>
              <?php } elseif ($user && $user['role'] === 'admin') { ?>
                <a class="btn" href="<?php echo h($url); ?>">Manage &rarr;</a>
              <?php } else { ?>
                <a class="btn" href="<?php echo h($url); ?>">View &rarr;</a>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <p class="muted" id="noMatches" hidden>No missions match these filters.</p>
    <div class="table-foot row mono small">
      <span id="showing" role="status"></span>
      <div class="pagination" id="pagination"></div>
    </div>
  </div>
</main>
<script src="js/common.js"></script>
<script src="js/missionfiles/missions.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
