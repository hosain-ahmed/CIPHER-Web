<?php require __DIR__ . '/../../includes/header.php'; ?>

<main class="profile-container">

    <!-- Left Column -->
    <div>

      <div class="box">
        <div class="box-header">
          <span><?php echo h(strtoupper($title)); ?></span>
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

          <?php if ($isAdmin) { ?>
            <div class="stats-grid">
              <div><small>AGENTS</small><div class="stat-val"><?php echo (int) $stats['agents']; ?></div></div>
              <div><small>LOCKED AGENTS</small><div class="stat-val"><?php echo (int) $stats['locked']; ?></div></div>
              <div><small>ACTIVE MISSIONS</small><div class="stat-val"><?php echo (int) $stats['missions']; ?></div></div>
            </div>
          <?php } else { ?>
            <div class="stats-grid">
              <div><small>AGENT RANK</small><div class="stat-val" id="statRank">#<?php echo $stats['agent_rank']; ?></div></div>
              <div><small>TOTAL XP</small><div class="stat-val" id="statXp"><?php echo $user['xp']; ?></div></div>
              <div><small>COIN RESERVE</small><div class="stat-val" id="statCoins"><?php echo $user['coins']; ?></div></div>
              <div><small>SOLVED</small><div class="stat-val" id="statSolved"><?php echo $stats['solved']; ?> / <?php echo $stats['total']; ?></div></div>
            </div>
          <?php } ?>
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
      <div class="box" id="security">
        <div class="box-header">
          <span>SECURITY & AUTHENTICATION</span>
        </div>
        <div class="box-body">
          <form method="post" action="profile.php#security">
            <input type="hidden" name="csrf" value="<?php echo h(csrfToken()); ?>">
            <input type="hidden" name="change_password" value="yes">
            <label for="currentPassword">Current Password</label>
            <input id="currentPassword" type="password" name="current_password" autocomplete="current-password" required>

            <div class="flex-inputs">
              <div>
                <label for="newPassword">New Password</label>
                <input id="newPassword" type="password" name="new_password" autocomplete="new-password" minlength="8" placeholder="8+ characters, 1 digit" required>
              </div>
              <div>
                <label for="confirmNewPassword">Confirm New Password</label>
                <input id="confirmNewPassword" type="password" name="confirm_password" autocomplete="new-password" placeholder="Re-enter password" required>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Change Password</button>
            <?php if ($passwordError !== '') { ?>
              <p class="alert alert-error" role="alert"><?php echo h($passwordError); ?></p>
            <?php } elseif ($passwordChanged) { ?>
              <p class="account-status" role="status">Password changed successfully.</p>
            <?php } ?>
          </form>
        </div>
      </div>

    </div>

    <!-- Right Column -->
    <div>

      <div class="box">
        <div class="box-header">
          <span>QUICK LINKS</span>
        </div>
        <div class="box-body">
          <?php if ($isAdmin) { ?>
            <a class="btn btn-primary" href="<?php echo page('dashboard'); ?>">Dashboard</a>
            <a class="btn" href="<?php echo page('agents'); ?>">Manage agents</a>
            <a class="btn" href="<?php echo page('create'); ?>?type=mission">Create mission</a>
          <?php } else { ?>
            <a class="btn btn-primary" href="<?php echo page('missions'); ?>">Browse missions</a>
            <a class="btn" href="<?php echo page('logs'); ?>">My activity</a>
            <a class="btn" href="<?php echo page('leaderboard'); ?>">Leaderboard</a>
          <?php } ?>
        </div>
      </div>

      <?php if (!$isAdmin) { ?>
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
                <a href="<?php echo page('mission'); ?>?id=<?php echo rawurlencode($solve['code']); ?>"><?php echo h($solve['code'] . ': ' . $solve['title']); ?></a>
                <small class="muted"><?php echo h($solve['category']); ?></small>
              </div>
              <span class="badge-green">+<?php echo $solve['xp_earned']; ?> XP</span>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="box">
        <div class="box-header">DELETE MY ACCOUNT</div>
        <div class="box-body">
          <p>This permanently removes your account, XP, coins, mission solves and activity logs.</p>
          <form id="deleteAccountForm" method="post">
            <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
            <input type="hidden" name="delete_account" value="yes">
            <label for="deletePassword">Current password</label>
            <input id="deletePassword" type="password" name="password" autocomplete="current-password" required>
            <label><input type="checkbox" name="confirm_delete" value="yes" required> I understand this cannot be undone.</label>
            <button class="btn" type="submit">Delete my account</button>
            <?php if ($deleteError !== '') { ?>
              <p class="alert alert-error" role="alert"><?php echo h($deleteError); ?></p>
            <?php } ?>
          </form>
        </div>
      </div>
      <?php } ?>
    </div>

</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
