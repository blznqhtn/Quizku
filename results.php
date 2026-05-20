<?php
session_start();
if (!isset($_SESSION['quiz_results']) || !isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
$results = $_SESSION['quiz_results'];
$page_title = 'Quiz Results';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box" style="text-align: center;">
            <h2>Quiz Selesai!</h2>
            
            <?php if ($results['is_new_high_score']): ?>
            <div class="alert" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: #000; font-weight: bold; animation: pulse 1.5s infinite;">
                🎉 NEW TOP SCORE! 🎉<br>Kamu adalah yang tertinggi di kategori ini!
            </div>
            <?php elseif ($results['is_personal_best']): ?>
            <div class="alert" style="background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%); color: #000; font-weight: bold; animation: pulse 1.5s infinite;">
                🌟 Personal Best! 🌟
            </div>
            <?php endif; ?>

            <div style="font-size: 1.2rem; margin: 2rem 0; line-height: 1.8;">
                <p><strong>Total Skor:</strong> <?php echo $results['score']; ?></p>
                <p><strong>Jawaban Benar:</strong> <?php echo $results['correct_answers']; ?> dari <?php echo $results['total_questions']; ?> 
                   (<?php echo number_format($results['accuracy'], 1); ?>%)</p>
                <p><strong>Waktu:</strong> <?php echo floor($results['time_taken'] / 60); ?>m <?php echo $results['time_taken'] % 60; ?>s</p>
                <p><strong>Tingkat Kesulitan:</strong> <?php echo ucfirst($results['difficulty']); ?></p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="leaderboard.php" class="btn"><i class="fas fa-trophy"></i> Lihat Leaderboard</a>
                <a href="dashboard.php" class="btn secondary"><i class="fas fa-home"></i> Kembali ke Beranda</a>
            </div>
        </div>
    </div>
    
    <style>
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
<?php 
unset($_SESSION['quiz_results']);
require_once 'includes/footer.php'; 
?>