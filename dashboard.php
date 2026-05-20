<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] === 'admin') {
    header('Location: admin/index.php');
    exit();
}
$page_title = 'QuizKu - Beranda';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box">
            <div class="top-nav">
                <div class="user-info">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</div>
                <div class="nav-links">
                    <a href="profile.php"><i class="fas fa-user"></i> Profil</a>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin/"><i class="fas fa-cog"></i> Admin</a>
                    <?php endif; ?>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                </div>
            </div>

            <h1>Welcome to QuizKu</h1>
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <p>Siap untuk menguji pengetahuanmu? Pilih menu di bawah ini!</p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 0;">
                <a href="settings.php" class="btn"><i class="fas fa-play"></i> Mulai Bermain</a>
                <a href="leaderboard.php" class="btn secondary"><i class="fas fa-trophy"></i> Leaderboard</a>
            </div>
        </div>
    </div>
<?php require_once 'includes/footer.php'; ?>