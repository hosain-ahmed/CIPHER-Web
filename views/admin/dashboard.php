<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <h1>Dashboard</h1>
  <section class="columns section">
    <div class="info-card">
      <div class="mono muted small">TOTAL ACCOUNTS</div>
      <h3 id="totalAccounts"><?php echo (int) $totals['accounts']; ?></h3>
    </div>
    <div class="info-card">
      <div class="mono muted small">TOTAL AGENTS</div>
      <h3 id="totalAgents"><?php echo (int) $totals['agents']; ?></h3>
      <span class="muted">Locked: <?php echo (int) $totals['locked']; ?></span>
    </div>
    <div class="info-card">
      <div class="mono muted small">ACTIVE MISSIONS</div>
      <h3 id="totalMissions"><?php echo (int) $totals['missions']; ?></h3>
    </div>
    <div class="info-card">
      <div class="mono muted small">AGENT SOLVES TODAY</div>
      <h3 id="solvedToday"><?php echo (int) $totals['solved_today']; ?></h3>
    </div>
  </section>

  <h2 class="section" id="activity">Recent platform activity</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th scope="col">Time</th>
          <th scope="col">Account</th>
          <th scope="col">Activity</th>
        </tr>
      </thead>
      <tbody id="recentActivity">
        <?php if (!$activity) { ?>
          <tr><td colspan="3">No activity yet.</td></tr>
        <?php } ?>
        <?php foreach ($activity as $entry) { ?>
          <tr>
            <td><?php echo h($entry['created_at']); ?></td>
            <td><?php echo h($entry['codename']); ?></td>
            <td><?php echo h($entry['event']); ?>: <?php echo h($entry['details']); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <h2 class="section">Top Agents</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th scope="col">Rank</th>
          <th scope="col">Agent</th>
          <th scope="col">XP</th>
        </tr>
      </thead>
      <tbody id="topAgents">
        <?php if (!$topAgents) { ?>
          <tr><td colspan="3">No agents yet.</td></tr>
        <?php } ?>
        <?php foreach ($topAgents as $agent) { ?>
          <tr>
            <td><?php echo (int) $agent['agent_rank']; ?></td>
            <td><?php echo h($agent['codename']); ?></td>
            <td><?php echo (int) $agent['xp']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
