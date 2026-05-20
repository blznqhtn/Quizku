<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_questions = $conn->query("SELECT COUNT(*) FROM questions")->fetch_row()[0];
$total_plays = $conn->query("SELECT COUNT(*) FROM scores")->fetch_row()[0];

$is_admin = true;
$page_title = 'Admin Dashboard - QuizKu';
require_once '../includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Admin Dashboard</h2>
                <a href="../logout.php" class="btn danger" style="width: auto;"><i class="fas fa-sign-out-alt"></i> Keluar</a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3><i class="fas fa-users"></i> Total Users</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: #6a11cb;"><?php echo $total_users; ?></p>
                </div>
                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3><i class="fas fa-question-circle"></i> Total Soal</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: #6a11cb;"><?php echo $total_questions; ?></p>
                </div>
                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3><i class="fas fa-play-circle"></i> Total Dimainkan</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: #6a11cb;"><?php echo $total_plays; ?></p>
                </div>
            </div>

            <div style="display: flex; gap: 1rem;">
                <a href="categories.php" class="btn"><i class="fas fa-list"></i> Kelola Kategori</a>
                <a href="questions.php" class="btn"><i class="fas fa-question"></i> Kelola Pertanyaan</a>
            </div>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
