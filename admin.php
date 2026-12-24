<?php
require __DIR__ . '/config.php';
session_start();
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}
$message = '';
$error = '';
if (empty($_SESSION['chart_admin'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $user = $_POST['username'] ?? '';
        $pass = $_POST['password'] ?? '';
        if ($user === ADMIN_USERNAME && ADMIN_PASSWORD_HASH !== 'PASTE_PASSWORD_HASH_HERE'
            && password_verify($pass, ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['chart_admin'] = true;
            header('Location: admin.php');
            exit;
        }
        $error = 'Login failed. Check the username and password hash in config.php.';
    }
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="admin-wrap"><form class="admin-panel" method="post"><h1>Admin Login</h1><?php if ($error): ?><p class="notice error"><?= h($error) ?></p><?php endif; ?><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button name="login" value="1">Login</button><p class="small">Set your admin password hash in config.php before logging in.</p><a href="index.php">View chart</a></form></main></body></html><?php
    exit;
}

try {
    $pdo = db();
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
        $date = $_POST['result_date'] ?? '';
        $time = $_POST['draw_time'] ?? '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $time)) {
            throw new RuntimeException('Enter a valid date and draw time.');
        }
        $vals = [];
        foreach (['sangam','chetak','super_result','mp_deluxe','bhagya_rekha','diamond'] as $field) {
            $v = trim($_POST[$field] ?? '');
            if ($v !== '' && !preg_match('/^\d{1,2}$/', $v)) throw new RuntimeException('Each result must be 1 or 2 digits.');
            $vals[] = $v === '' ? null : str_pad($v, 2, '0', STR_PAD_LEFT);
        }
        $sql = "INSERT INTO results (result_date, draw_time, sangam, chetak, super_result, mp_deluxe, bhagya_rekha, diamond)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE sangam=VALUES(sangam), chetak=VALUES(chetak),
                super_result=VALUES(super_result), mp_deluxe=VALUES(mp_deluxe),
                bhagya_rekha=VALUES(bhagya_rekha), diamond=VALUES(diamond)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_merge([$date, $time . ':00'], $vals));
        $message = 'Result saved.';
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
        $stmt = $pdo->prepare('DELETE FROM results WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        $message = 'Result deleted.';
    }
    $list = $pdo->query('SELECT * FROM results ORDER BY result_date DESC, sort_order ASC, draw_time ASC LIMIT 250')->fetchAll();
} catch (Throwable $e) {
    $error = $e->getMessage();
    $list = [];
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Manage Results</title><link rel="stylesheet" href="assets/style.css"></head><body>
<main class="admin-wrap">
<section class="admin-panel wide">
<div class="admin-top"><h1>Manage Daily Results</h1><a href="admin.php?logout=1">Logout</a></div>
<?php if ($message): ?><p class="notice success"><?= h($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="notice error"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="admin-form">
<label>Date<input type="date" name="result_date" value="<?= h(date('Y-m-d')) ?>" required></label>
<label>Draw Time<input type="time" name="draw_time" value="09:00" required></label>
<?php foreach (['sangam'=>'Sangam','chetak'=>'Chetak','super_result'=>'Super','mp_deluxe'=>'MP Deluxe','bhagya_rekha'=>'Bhagya Rekha','diamond'=>'Diamond'] as $field=>$label): ?>
<label><?= h($label) ?><input name="<?= h($field) ?>" inputmode="numeric" maxlength="2" placeholder="00"></label>
<?php endforeach; ?>
<button name="save" value="1">Save / Update Result</button>
</form>
<h2>Recent Results</h2>
<div class="table-wrap"><table class="admin-table"><thead><tr><th>Date</th><th>Time</th><th>Sangam</th><th>Chetak</th><th>Super</th><th>MP Deluxe</th><th>Bhagya Rekha</th><th>Diamond</th><th>Action</th></tr></thead><tbody>
<?php foreach ($list as $r): ?><tr><td><?= h($r['result_date']) ?></td><td><?= h(date('h:i A',strtotime($r['draw_time']))) ?></td><?php foreach (['sangam','chetak','super_result','mp_deluxe','bhagya_rekha','diamond'] as $f): ?><td><?= h($r[$f]) ?></td><?php endforeach; ?><td><form method="post" onsubmit="return confirm('Delete this result?')"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="danger" name="delete" value="1">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<p><a href="index.php">Open public chart</a></p>
</section></main></body></html>
