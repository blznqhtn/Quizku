<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_POST['question_id']) || !isset($_POST['answer'])) {
    echo json_encode(['error' => 'Invalid request']);
    exit();
}

$qid = (int)$_POST['question_id'];
$answer = strtolower($_POST['answer']);

$query = "SELECT correct_answer, explanation FROM questions WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $qid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Question not found']);
    exit();
}

$row = $result->fetch_assoc();
$is_correct = ($row['correct_answer'] === $answer);

// Update session score if correct.
if (isset($_SESSION['quiz'])) {
    if (!isset($_SESSION['quiz']['answered'][$qid])) { // Prevent double scoring
        $_SESSION['quiz']['answered'][$qid] = true;
        if ($is_correct) {
            $_SESSION['quiz']['score'] += $_SESSION['quiz']['points_per_question'];
            $_SESSION['quiz']['correct']++;
        }
    }
}

echo json_encode([
    'correct' => $is_correct,
    'correct_answer' => $row['correct_answer'],
    'explanation' => $row['explanation'] ?: 'Jawaban yang benar adalah ' . strtoupper($row['correct_answer'])
]);
