<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <h1>Agents</h1>
  <p class="mono">Agents: <?php echo $agentCount; ?> · Admins: <?php echo count($agents) - $agentCount; ?> · Total accounts: <?php echo count($agents); ?></p>
  <?php if ($notice !== '') { ?>
    <p role="status"><?php echo h($notice); ?></p>
  <?php } ?>
  <section class="filters section">
    <button class="btn" type="button" disabled>+ Create agent (preview)</button>
    <input class="form-control search-field" type="text" id="search" aria-label="Search agents" placeholder="Search codename...">
    <select class="form-control" id="role" aria-label="Filter by role">
      <option value="">All Roles</option>
      <option value="Agent">Agent</option>
      <option value="Admin">Admin</option>
    </select>
    <button class="btn" id="clearFilter">Clear Filter</button>
  </section>
  <div class="table-wrap section">
    <table class="data-table" id="agents">
      <thead>
        <tr>
          <th scope="col">Codename</th>
          <th scope="col">Email</th>
          <th scope="col">Role</th>
          <th scope="col">Status</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody id="agentRows">
        <?php foreach ($agents as $agent) { ?>
          <?php
          $role = 'Agent';
          if ($agent['role'] === 'admin') {
              $role = 'Admin';
          }
          ?>
          <tr>
            <td class="searchable"><?php echo h($agent['codename']); ?></td>
            <td><?php echo h($agent['email']); ?></td>
            <td class="filter-value"><?php echo $role; ?></td>
            <td><?php echo h(ucfirst($agent['status'])); ?></td>
            <td>
              <?php if ($agent['role'] === 'user') { ?>
                <form method="post" action="agents.php">
                  <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
                  <input type="hidden" name="agent_id" value="<?php echo (int) $agent['id']; ?>">
                  <?php if ($agent['status'] === 'active') { ?>
                    <button class="btn" name="status" value="locked">Lock</button>
                  <?php } else { ?>
                    <button class="btn" name="status" value="active">Unlock</button>
                  <?php } ?>
                </form>
                <button class="btn" type="button" disabled>Promote (preview)</button>
                <?php if ($agent['status'] === 'locked' && $agent['has_history']) { ?>
                  <span class="secondary-text">History retained. Cannot delete.</span>
                <?php } ?>
              <?php } elseif ($agent['id'] === 1 || $agent['id'] === $user['id']) { ?>
                Protected
              <?php } ?>
              <?php if ($agent['role'] === 'user' && $agent['status'] === 'locked' && !$agent['has_history']) { ?>
                <details>
                  <summary>Delete agent</summary>
                  <form method="post" action="agents.php">
                    <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
                    <input type="hidden" name="agent_id" value="<?php echo (int) $agent['id']; ?>">
                    <label><input type="checkbox" name="confirm" value="yes" required> Permanently delete <?php echo h($agent['codename']); ?></label>
                    <button class="btn" name="action" value="delete">Confirm deletion</button>
                  </form>
                </details>
              <?php } elseif ($agent['role'] === 'admin' && $agent['id'] !== 1 && $agent['id'] !== $user['id']) { ?>
                <details>
                  <summary>Demote to agent</summary>
                  <form method="post" action="agents.php">
                    <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
                    <input type="hidden" name="agent_id" value="<?php echo (int) $agent['id']; ?>">
                    <label><input type="checkbox" name="confirm" value="yes" required> Remove admin access from <?php echo h($agent['codename']); ?></label>
                    <button class="btn" name="action" value="demote">Confirm demotion</button>
                  </form>
                </details>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <p id="noMatches" role="status" class="muted" hidden>No agents match these filters.</p>
</main>
<script src="js/reports.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
