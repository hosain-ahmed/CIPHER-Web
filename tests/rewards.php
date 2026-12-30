<?php
// Use a disposable demo database. Temporary tables keep committed rewards local to this connection.
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/../models/Mission.php';

db()->exec('CREATE TEMPORARY TABLE users AS SELECT * FROM users');
db()->exec('CREATE TEMPORARY TABLE mission_solves AS SELECT user_id, mission_id, xp_earned, coins_earned FROM mission_solves WHERE 1 = 0');
db()->exec('CREATE TEMPORARY TABLE activity_logs (id INT AUTO_INCREMENT PRIMARY KEY)
            AS SELECT user_id, event, details, xp, coins FROM activity_logs WHERE 1 = 0');
$model = new Mission(db());
$admin = $model->submitAnswer(1, 'L-302', '101');
$locked = $model->submitAnswer(3, 'L-302', '101');
if ($admin['status'] !== 'forbidden' || $locked['status'] !== 'unauthorized'
    || db()->query('SELECT COUNT(*) FROM mission_solves')->fetchColumn() !== 0
    || db()->query('SELECT COUNT(*) FROM activity_logs')->fetchColumn() !== 0
    || db()->query('SELECT xp, coins FROM users WHERE id = 1')->fetch() !== ['xp' => 0, 'coins' => 100]) {
    throw new RuntimeException('Only active agents may submit answers or receive rewards.');
}
$wrong = $model->submitAnswer(2, 'L-302', 'wrong');
$correct = $model->submitAnswer(2, 'L-302', '101');
$retry = $model->submitAnswer(2, 'L-302', '101');
if ($wrong['status'] !== 'incorrect' || $correct['status'] !== 'solved' || $retry['status'] !== 'duplicate') {
    throw new RuntimeException('Unexpected answer result.');
}
$balance = db()->query('SELECT xp, coins FROM users WHERE id = 2')->fetch();
$logs = db()->query('SELECT event, xp, coins FROM activity_logs ORDER BY id')->fetchAll();
if ($balance !== ['xp' => 200, 'coins' => 160] || $model->getSolvedCodes(2) !== ['L-302']
    || $logs !== [['event' => 'Mission Failed', 'xp' => 0, 'coins' => 0],
                  ['event' => 'Mission Solved', 'xp' => 150, 'coins' => 45]]) {
    throw new RuntimeException('Unexpected balance, solves or activity.');
}
echo "Reward checks passed.\n";
