<?php
require __DIR__ . '/config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$selectedDate = $_GET['date'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate) || !checkdate((int)substr($selectedDate,5,2), (int)substr($selectedDate,8,2), (int)substr($selectedDate,0,4))) {
    $selectedDate = date('Y-m-d');
}
$results = [];
$error = '';
try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT draw_time, sangam, chetak, super_result, mp_deluxe, bhagya_rekha, diamond
                           FROM results WHERE result_date = ? ORDER BY sort_order ASC, draw_time ASC");
    $stmt->execute([$selectedDate]);
    $results = $stmt->fetchAll();
} catch (Throwable $e) {
    $error = 'Database connection is not ready. Check config.php and import database.sql.';
}
$columns = ['DrawTime','SANGAM','CHETAK','SUPER','MP DELUXE','BHAGYA REKHA','DIAMOND'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daily Result Chart</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="page">
    <section class="chart-card">
      <header class="chart-header">
        <h1>Daily Result Chart</h1>
        <form class="date-form" method="get">
          <label for="date">Select Date</label>
          <input id="date" type="date" name="date" value="<?= h($selectedDate) ?>">
          <button type="submit">Search</button>
        </form>
      </header>

      <?php if ($error): ?>
        <p class="notice error"><?= h($error) ?></p>
      <?php elseif (!$results): ?>
        <p class="notice">No results found for <?= h(date('d-m-Y', strtotime($selectedDate))) ?>.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr>
              <?php foreach ($columns as $column): ?><th><?= h($column) ?></th><?php endforeach; ?>
            </tr></thead>
            <tbody>
              <?php foreach ($results as $row): ?>
                <tr>
                  <td class="time"><?= h(date('h:i A', strtotime($row['draw_time']))) ?></td>
                  <td><?= h($row['sangam']) ?></td>
                  <td><?= h($row['chetak']) ?></td>
                  <td><?= h($row['super_result']) ?></td>
                  <td><?= h($row['mp_deluxe']) ?></td>
                  <td><?= h($row['bhagya_rekha']) ?></td>
                  <td><?= h($row['diamond']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
      <footer class="chart-footer">
        <div>Results are displayed for information only.</div>
        <div>Daily Result Chart</div>
      </footer>
    </section>
  </main>
</body>
</html>
