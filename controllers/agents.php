<?php
require_once __DIR__ . '/../models/Admin.php';

$user = requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $agentId = filter_input(INPUT_POST, 'agent_id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status');
    if (!$agentId || $agentId < 1 || !in_array($status, ['active', 'locked'], true)) {
        http_response_code(400);
        exit('Choose a valid agent and status.');
    }
    if ($agentId === $user['id']) {
        http_response_code(403);
        exit('You cannot change your own status.');
    }
    if (!updateAgentStatus($agentId, $status)) {
        http_response_code(409);
        exit('No change made. Only regular agents with a different status can be updated.');
    }
    $_SESSION['agentNotice'] = 'Agent status changed to ' . $status . '.';
    header('Location: agents.php', true, 303);
    exit;
}

$notice = $_SESSION['agentNotice'] ?? '';
unset($_SESSION['agentNotice']);
$agents = getAgents();
$title = 'Agents';
require __DIR__ . '/../views/admin/agents.php';
