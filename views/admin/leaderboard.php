<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <h1>Leaderboard</h1>
  <p class="muted">Agent rankings based on total XP earned.</p>
  <section class="columns section">
    <div class="info-card">
      <div class="mono muted small">TOTAL AGENTS</div>
      <h3 id="leaderboardAgentCount"><?php echo $agentCount; ?></h3>
    </div>
    <div class="info-card">
      <div class="mono muted small">MINIMUM XP</div>
      <h3 id="leaderboardMinXp"><?php echo (int) $minimumXp; ?> XP</h3>
    </div>
  </section>
  <div class="filters section">
    <input class="form-control search-field" type="text" id="search" aria-label="Search leaderboard" placeholder="Search agent...">
    <button class="btn" id="clearFilter">Clear Filter</button>
  </div>
  <div class="table-wrap section">
    <table class="data-table" id="leaderboard">
      <thead>
        <tr>
          <th scope="col">Rank</th>
          <th scope="col">Agent</th>
          <th scope="col">Tier</th>
          <th scope="col">Total XP</th>
          <th scope="col">Missions</th>
        </tr>
      </thead>
      <tbody id="leaderboardRows">
        <?php if (!$agents) { ?>
          <tr><td colspan="5">No agents yet.</td></tr>
        <?php } ?>
        <?php foreach ($agents as $agent) { ?>
          <tr>
            <td><?php echo (int) $agent['agent_rank']; ?></td>
            <td class="searchable"><?php echo h($agent['codename']); ?></td>
            <td><?php echo h(getTier($agent['xp'])); ?></td>
            <td><?php echo (int) $agent['xp']; ?></td>
            <td><?php echo (int) $agent['solves']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <p id="noMatches" role="status" class="muted" hidden>No agents match this search.</p>
</main>
<script src="js/reports.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
