<?php
function signedAmount(int $amount): string
{
    if ($amount > 0) {
        return '+' . $amount;
    }
    return (string) $amount;
}

require __DIR__ . '/../../includes/header.php';
?>
<main class="container page">
  <h1>Activity Log</h1>
  <p class="muted">Your recent activity.</p>
  <section class="filters section">
    <input class="form-control search-field" type="text" id="search" aria-label="Search activity" placeholder="Search activity...">
    <select class="form-control" id="event" aria-label="Filter by event">
      <option value="">All Events</option>
      <?php foreach ($events as $event) { ?>
        <option value="<?php echo h($event); ?>"><?php echo h($event); ?></option>
      <?php } ?>
    </select>
    <button class="btn" id="clearFilter">Clear Filter</button>
  </section>
  <div class="table-wrap section">
    <table class="data-table" id="logs">
      <thead>
        <tr>
          <th scope="col">Time</th>
          <th scope="col">Agent</th>
          <th scope="col">Event</th>
          <th scope="col">Details</th>
          <th scope="col">XP</th>
          <th scope="col">Coins</th>
        </tr>
      </thead>
      <tbody id="logRows">
        <?php if (!$logs) { ?>
          <tr><td colspan="6">No activity yet.</td></tr>
        <?php } ?>
        <?php foreach ($logs as $entry) { ?>
          <tr>
            <td><?php echo h($entry['created_at']); ?></td>
            <td><?php echo h($user['codename']); ?></td>
            <td class="searchable filter-value"><?php echo h($entry['event']); ?></td>
            <td class="searchable"><?php echo h($entry['details']); ?></td>
            <td><?php echo signedAmount($entry['xp']); ?></td>
            <td><?php echo signedAmount($entry['coins']); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <p id="noMatches" role="status" class="muted" hidden>No activity matches these filters.</p>
</main>
<script src="js/reports.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
