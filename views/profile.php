<?php require __DIR__ . '/../../includes/header.php'; ?>

<main class="profile-container">

    <!-- Left Column -->
    <div>

      <!-- Agent Telemetry Box -->
      <div class="box">
        <div class="box-header">
          <span>AGENT TELEMETRY RECORD</span>
          <span class="account-status">STATUS: ACTIVE</span>
        </div>
        <div class="box-body">
          <div class="agent-card">
            <div class="avatar-box">[ 0x ]</div>
            <div>
              <h1 id="profileCardName"><?php echo h($user['codename']); ?></h1>
              <p class="muted">Enlisted: <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
            </div>
          </div>

          <div class="stats-grid">
            <div><small>GLOBAL RANK</small><div class="stat-val" id="statRank">#<?php echo $stats['agent_rank']; ?></div></div>
            <div><small>TOTAL XP</small><div class="stat-val" id="statXp"><?php echo $user['xp']; ?></div></div>
            <div><small>COIN RESERVE</small><div class="stat-val" id="statCoins"><?php echo $user['coins']; ?></div></div>
            <div><small>SOLVED</small><div class="stat-val" id="statSolved"><?php echo $stats['solved']; ?> / <?php echo $stats['total']; ?></div></div>
            <div><small>BOUNTIES</small><div class="stat-val">TBC</div></div>
          </div>
        </div>
      </div>

      <!-- Identity Attributes Box -->
      <div class="box">
        <div class="box-header">
          <span>IDENTITY ATTRIBUTES</span>
          <span>CONFIDENTIAL</span>
        </div>
        <div class="box-body">
          <form id="profileForm" method="post">
            <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
            <label for="profileName">Operator Full Name</label>
            <input id="profileName" type="text" name="full_name" value="<?php echo h($name); ?>" maxlength="100" required>

            <label for="profileEmail">Institutional / Contact Email</label>
            <input id="profileEmail" type="email" name="email" value="<?php echo h($email); ?>" maxlength="254" required>
            <small class="muted">🔒 Private - not visible on public profile.</small>

            <button type="submit" class="btn btn-primary">Save Changes</button>
            <?php if ($error !== '') { ?>
              <p class="alert alert-error" role="alert"><?php echo h($error); ?></p>
            <?php } elseif ($saved) { ?>
              <p class="account-status" role="status">Changes saved.</p>
            <?php } ?>
          </form>
        </div>
      </div>

      <!-- Security & Authentication Box -->
      <div class="box">
        <div class="box-header">
          <span>SECURITY & AUTHENTICATION</span>
          <span>COMING SOON</span>
        </div>
        <div class="box-body">
          <fieldset disabled>
            <label for="currentPassword">Current Password</label>
            <input id="currentPassword" type="password" placeholder="Current password" required>

            <div class="flex-inputs">
              <div>
                <label for="newPassword">New Password</label>
                 <input id="newPassword" type="password" placeholder="8+ characters, 1 digit" required>
              </div>
              <div>
                <label for="confirmNewPassword">Confirm New Password</label>
                <input id="confirmNewPassword" type="password" placeholder="Re-enter password" required>
              </div>
            </div>

            <button type="button" class="btn">Update Password (preview)</button>
          </fieldset>
        </div>
      </div>

    </div>

    <!-- Right Column -->
    <div>

      <!-- Monogram Glyph Selection -->
      <div class="box">
        <div class="box-header">
          <span>MONOGRAM GLYPH PREVIEW</span>
          <span>GEOMETRIC</span>
        </div>
        <div class="box-body">
          <p class="muted">Standard competitive monogram formats for scoreboard display.</p>
          <div class="glyphs">
            <div class="glyph-item">[ 0x ]</div>
            <div class="glyph-item">// K //</div>
            <div class="glyph-item">&lt; N3 &gt;</div>
            <div class="glyph-item">[ # ]</div>
          </div>
        </div>
      </div>

      <!-- Recently Solved Missions -->
      <div class="box">
        <div class="box-header">
          <span>RECENTLY SOLVED MISSIONS</span>
          <span id="solvedCountLabel">Total: <?php echo $stats['solved']; ?></span>
        </div>
        <div class="box-body" id="recentSolved">
          <?php if (!$solves) { ?>
            <p class="muted">No solved missions yet.</p>
          <?php } ?>
          <?php foreach ($solves as $solve) { ?>
            <div class="mission-row">
              <div>
                <strong><?php echo h($solve['code']); ?>: <?php echo h($solve['title']); ?></strong>
                <small class="muted"><?php echo h($solve['category']); ?></small>
              </div>
              <span class="badge-green">+<?php echo $solve['xp_earned']; ?> XP</span>
            </div>
          <?php } ?>
        </div>
      </div>

    </div>

</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
