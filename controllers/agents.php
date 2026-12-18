<?php
require_once __DIR__ . '/../models/Admin.php';

$user = requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $agentId = filter_input(INPUT_POST, 'agent_id', FILTER_VALIDATE_INT);
    $action = filter_input(INPUT_POST, 'action');
    if (!$agentId || $agentId < 1) {
        http_response_code(400);
        exit('Choose a valid agent.');
    }
    if ($agentId === $user['id']) {
        http_response_code(403);
        exit('You cannot manage your own account here.');
    }
    if ($action === null) {
        $status = filter_input(INPUT_POST, 'status');
        if (!in_array($status, ['active', 'locked'], true)) {
            http_response_code(400);
            exit('Choose a valid status.');
        }
        if (!updateAgentStatus($agentId, $status)) {
            http_response_code(409);
            exit('No change made. Only regular agents with a different status can be updated.');
        }
        $_SESSION['agentNotice'] = 'Agent status changed to ' . $status . '.';
    } elseif ($action === 'delete' && filter_input(INPUT_POST, 'confirm') === 'yes') {
        if (!deleteLockedAgent($agentId)) {
            http_response_code(409);
            exit('Only locked agents without solves or activity can be deleted.');
        }
        $_SESSION['agentNotice'] = 'Agent deleted.';
    } elseif ($action === 'demote' && filter_input(INPUT_POST, 'confirm') === 'yes') {
        if (!demoteAdmin($user['id'], $agentId)) {
            http_response_code(409);
            exit('This account cannot be demoted.');
        }
        $_SESSION['agentNotice'] = 'Administrator changed to agent.';
    } else {
        http_response_code(400);
        exit('Choose and confirm a valid action.');
    }
    header('Location: agents.php', true, 303);
    exit;
}

$notice = $_SESSION['agentNotice'] ?? '';
unset($_SESSION['agentNotice']);
$agents = getAgents();
$agentCount = 0;
foreach ($agents as $agent) {
    if ($agent['role'] === 'user') {
        $agentCount++;
    }
}
$title = 'Agents';
require __DIR__ . '/../views/admin/agents.php';
