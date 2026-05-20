<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['quiz'])) {
    header('Location: dashboard.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$quiz = $_SESSION['quiz'];

$time_taken = time() - $quiz['start_time'];
$score = round($quiz['score'], 2);
if ($score > 100) $score = 100;

// Save the new score
$query = "INSERT INTO scores (user_id, category_id, difficulty, total_questions, correct_answers, total_points, time_taken) 
          VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("iisiidi", $user_id, $quiz['category_id'], $quiz['difficulty'], $quiz['total'], $quiz['correct'], $score, $time_taken);
$stmt->execute();

// Get top score from others
$query_high = "SELECT MAX(total_points) as best FROM scores WHERE category_id=? AND difficulty=? AND user_id!=?";
$stmt_high = $conn->prepare($query_high);
$stmt_high->bind_param("isi", $quiz['category_id'], $quiz['difficulty'], $user_id);
$stmt_high->execute();
$best_other = $stmt_high->get_result()->fetch_assoc()['best'];

// Get personal best
$query_personal = "SELECT MAX(total_points) as pb FROM scores WHERE user_id=? AND category_id=? AND difficulty=?";
$stmt_pb = $conn->prepare($query_personal);
$stmt_pb->bind_param("iis", $user_id, $quiz['category_id'], $quiz['difficulty']);
$stmt_pb->execute();
$personal_best = $stmt_pb->get_result()->fetch_assoc()['pb'];

$_SESSION['quiz_results'] = [
    'score' => $score,
    'correct_answers' => $quiz['correct'],
    'total_questions' => $quiz['total'],
    'accuracy' => ($quiz['correct'] / $quiz['total']) * 100,
    'time_taken' => $time_taken,
    'difficulty' => $quiz['difficulty'],
    'is_new_high_score' => ($best_other === null || $score > $best_other),
    'is_personal_best' => ($score >= $personal_best)
];

unset($_SESSION['quiz']);
header('Location: results.php');
exit();
?>