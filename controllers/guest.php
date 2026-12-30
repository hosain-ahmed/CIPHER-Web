<?php
require_once __DIR__ . '/../models/Guest.php';

$user = currentUser();
if ($user) {
    http_response_code(403);
    exit('The guest lab is only available while signed out.');
}

$title = 'Guest lab';
$section = 'tutorial';
if (isset($_GET['section'])) {
    $section = $_GET['section'];
}
if (!in_array($section, ['tutorial', 'practice', 'quiz'], true)) {
    http_response_code(404);
    exit('Guest activity not found.');
}

$error = '';
$result = null;
if ($section === 'practice') {
    $challenges = practiceChallenges();
    $key = 'sequence';
    if (isset($_GET['challenge'])) {
        $key = $_GET['challenge'];
    }
    if (!is_string($key) || !isset($challenges[$key])) {
        http_response_code(404);
        exit('Practice challenge not found.');
    }
    $challenge = $challenges[$key];
} elseif ($section === 'quiz') {
    $questions = skillQuestions();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    if ($section === 'practice') {
        $answer = trim((string) filter_input(INPUT_POST, 'answer'));
        if ($answer === '' || strlen($answer) > 32) {
            $error = 'Enter a short answer.';
        } elseif (strtoupper($answer) === $challenge['answer']) {
            $result = 'Correct! ' . $challenge['explanation'];
        } else {
            $error = 'Not quite. Open the hint and try again.';
        }
    } elseif ($section === 'quiz') {
        if (isset($_POST['responses']) && is_array($_POST['responses'])) {
            $result = assessSkills($_POST['responses']);
        }
        if (!$result) {
            $error = 'Choose one option for every question.';
        }
    }
}
require __DIR__ . '/../views/guest.php';
