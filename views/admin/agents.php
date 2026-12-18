<?php require __DIR__ . '/../../includes/header.php'; ?>
<main class="container page">
  <h1>Agents</h1>
  <?php if ($notice !== '') { ?>
    <p role="status"><?php echo h($notice); ?></p>
  <?php } ?>
  <section class="filters section">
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
              <?php } else { ?>
                Protected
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
