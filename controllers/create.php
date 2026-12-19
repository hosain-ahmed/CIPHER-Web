<?php
require_once __DIR__ . '/../models/Mission.php';

$user = requireAdmin();
$missionModel = new Mission(db());
$categories = ['Cryptography', 'Web Security', 'Reverse Engineering', 'Forensics', 'Logic', 'Misc'];
$difficulties = ['easy', 'medium', 'hard'];
$editing = isset($_GET['id']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
}

if ($editing) {
    $code = trim((string) filter_input(INPUT_GET, 'id'));
    $mission = $missionModel->getMissionByCode($code);
    if (!$mission) {
        http_response_code(404);
        exit('Mission not found or already archived.');
    }
    $title = 'Edit Mission';
    $buttonText = 'Save changes';
} else {
    $mission = ['code' => '', 'title' => '', 'subtitle' => '', 'category' => 'Cryptography',
                'difficulty' => 'easy', 'description' => '', 'payload' => '', 'hint' => '',
                'xp' => 50, 'coins' => 15];
    $title = 'Create Mission';
    $buttonText = 'Create mission';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$editing) {
        $mission['code'] = strtoupper(trim((string) filter_input(INPUT_POST, 'code')));
    }
    $fields = ['title', 'subtitle', 'category', 'difficulty', 'description', 'payload', 'hint', 'xp', 'coins'];
    foreach ($fields as $field) {
        $mission[$field] = trim((string) filter_input(INPUT_POST, $field));
    }
    $answer = trim((string) filter_input(INPUT_POST, 'answer'));
    $rewardRange = ['options' => ['min_range' => 0, 'max_range' => 2147483647]];
    if (!preg_match('/^[A-Z0-9][A-Z0-9_-]{0,19}$/', $mission['code'])) {
        $error = 'Use a mission ID of 1–20 letters, digits, hyphens or underscores, starting with a letter or digit.';
    } elseif (!preg_match('/^.{1,120}$/u', $mission['title']) || !preg_match('/^.{0,120}$/u', $mission['subtitle'])) {
        $error = 'Enter a title. Title and subtitle can each contain up to 120 characters.';
    } elseif (!in_array($mission['category'], $categories, true) || !in_array($mission['difficulty'], $difficulties, true)) {
        $error = 'Select a valid category and difficulty.';
    } elseif ($mission['description'] === '' || strlen($mission['description']) > 65535 || strlen($mission['payload']) > 65535) {
        $error = 'Enter a description. Description and payload can each contain up to 65,535 bytes.';
    } elseif ((!$editing && $answer === '') || !preg_match('/^.{0,200}$/u', $answer) || !preg_match('/^.{0,200}$/u', $mission['hint'])) {
        $error = 'New missions need an answer. Answer and hint can each contain up to 200 characters.';
    } elseif (filter_var($mission['xp'], FILTER_VALIDATE_INT, $rewardRange) === false
              || filter_var($mission['coins'], FILTER_VALIDATE_INT, $rewardRange) === false) {
        $error = 'XP and coins must be whole numbers between 0 and 2147483647.';
    } elseif ($editing) {
        if (!$missionModel->updateMission($mission, $answer)) {
            $error = 'This mission is no longer available.';
        }
    } elseif (!$missionModel->createMission($mission, $answer)) {
        $error = 'That mission ID is already in use.';
    }

    if ($error === '') {
        header('Location: mission.php?id=' . rawurlencode($mission['code']), true, 303);
        exit;
    }
    http_response_code(422);
}
require __DIR__ . '/../views/missions/create.php';
