<?php
require_once __DIR__ . '/../models/Mission.php';

header('Content-Type: application/json; charset=utf-8');
try {
    requirePost(true);
    $user = currentUser();
    if (!$user) {
        http_response_code(401);
        exit(json_encode(['status' => 'error', 'message' => 'Please sign in again.']));
    }
    if (!isAgent($user)) {
        http_response_code(403);
        exit(json_encode(['status' => 'forbidden', 'message' => 'Only agents can submit mission answers.']));
    }

    $code = trim((string) filter_input(INPUT_POST, 'code'));
    $answer = trim((string) filter_input(INPUT_POST, 'answer'));
    if ($code === '' || $answer === '' || !preg_match('/^.{1,200}$/u', $answer)) {
        http_response_code(400);
        exit(json_encode(['status' => 'error', 'message' => 'Provide a mission code and an answer of 1–200 characters.']));
    }

    $missionModel = new Mission(db());
    $result = $missionModel->submitAnswer($user['id'], $code, $answer);
    if ($result['status'] === 'missing') {
        http_response_code(404);
    } elseif ($result['status'] === 'unauthorized') {
        http_response_code(401);
    } elseif ($result['status'] === 'forbidden') {
        http_response_code(403);
    }
    echo json_encode($result);
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not save the attempt. Please try again.']);
}
