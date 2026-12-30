<?php

function practiceChallenges(): array
{
    return [
        'sequence' => [
            'title' => 'Number pattern',
            'prompt' => 'Which number comes next?  3, 6, 12, 24, …',
            'hint' => 'Compare each number with the one before it. What is the multiplier?',
            'answer' => '48',
            'explanation' => 'Each number is twice its predecessor.'
        ],
        'binary' => [
            'title' => 'Binary counter',
            'prompt' => 'Convert the binary number 1101 to decimal.',
            'hint' => 'From left to right the places are worth 8, 4, 2 and 1.',
            'answer' => '13',
            'explanation' => 'Add the place values with a 1: 8 + 4 + 1.'
        ],
        'logic' => [
            'title' => 'Queue order',
            'prompt' => 'A, B and C are in a queue. B is ahead of A. C is behind A. Which letter is in the middle?',
            'hint' => 'Write the queue from front to back, starting with B.',
            'answer' => 'A',
            'explanation' => 'B is first, A follows B, and C is last.'
        ]
    ];
}

function skillQuestions(): array
{
    return [
        ['prompt' => 'Which value is a single binary digit?', 'options' => ['2', '1', '10'], 'correct' => 1],
        ['prompt' => 'Which operation is true only when both inputs are true?', 'options' => ['OR', 'XOR', 'AND'], 'correct' => 2],
        ['prompt' => 'How many different values can three bits represent?', 'options' => ['8', '6', '3'], 'correct' => 0],
        ['prompt' => 'Which decimal number equals hexadecimal 1A?', 'options' => ['16', '20', '26'], 'correct' => 2],
        ['prompt' => 'A loop starts at 1 and doubles its value until it reaches or exceeds 20. How many doublings occur?', 'options' => ['4', '5', '6'], 'correct' => 1]
    ];
}

function assessSkills(array $responses): ?array
{
    $score = 0;
    $questions = skillQuestions();
    foreach ($questions as $index => $question) {
        if (!isset($responses[$index]) || !is_string($responses[$index])
            || !isset($question['options'][$responses[$index]])) {
            return null;
        }
        if ($responses[$index] === (string) $question['correct']) {
            $score++;
        }
    }

    if ($score <= 2) {
        $difficulty = 'Easy';
        $advice = 'Practice number patterns and binary place values before trying longer challenges.';
    } elseif ($score <= 4) {
        $difficulty = 'Medium';
        $advice = 'Try a logic mission. Write out each condition before combining them.';
    } else {
        $difficulty = 'Hard';
        $advice = 'Try a multi-step challenge. If no Hard missions are available, try Medium without hints.';
    }
    return ['score' => $score, 'difficulty' => $difficulty, 'advice' => $advice];
}
