<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
$page_title = 'QuizKu - Platform Kuis Interaktif';
require_once 'includes/header.php';
?>
<style>
    /* Landing Page Specific Styles */
    .hero-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 2rem;
        gap: 2rem;
    }
    .hero-content {
        flex: 1;
        animation: slideInLeft 1s ease forwards;
    }
    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        text-align: left;
        background: linear-gradient(135deg, #FFD700, #FFA500);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero-content p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        color: var(--text-main);
    }
    .hero-buttons {
        display: flex;
        gap: 1rem;
    }
    .hero-buttons .btn {
        width: auto;
        padding: 1rem 2rem;
        font-weight: bold;
    }
    .hero-image {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        animation: slideInRight 1s ease forwards;
        position: relative;
    }
    .hero-image img {
        width: 100%;
        max-width: 500px;
        filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));
        animation: float 6s ease-in-out infinite;
        transition: all 0.3s ease;
    }
    
    [data-theme="dark"] .hero-image img {
        background: radial-gradient(circle, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 60%, transparent 70%);
        border-radius: 50%;
        padding: 2rem;
        filter: drop-shadow(0 0 30px rgba(106, 17, 203, 0.5));
    }
    .features-section {
        padding: 4rem 2rem;
        background: var(--bg-alt);
    }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    .feature-card {
        background: var(--bg-box);
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .feature-card:hover {
        transform: translateY(-10px);
    }
    .feature-card i {
        font-size: 3rem;
        color: #6a11cb;
        margin-bottom: 1rem;
    }
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    @media (max-width: 768px) {
        .hero-section {
            flex-direction: column;
            text-align: center;
            padding-top: 100px;
        }
        .hero-content h1 { text-align: center; font-size: 2.5rem; }
        .hero-buttons { justify-content: center; }
    }
</style>

<div class="container" style="padding: 0; align-items: stretch; background: var(--bg-body);">
    <div style="width: 100%; max-width: 1400px; margin: 0 auto;">
        
        <!-- Header / Nav -->
        <nav style="padding: 2rem; display: flex; justify-content: flex-end; align-items: center;">
            <!-- Logo is now fixed globally -->
        </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <h1>Uji Pengetahuanmu Tanpa Batas!</h1>
                <p>Platform kuis interaktif terbaik untuk mengasah otakmu. Pilih berbagai kategori soal, atur tingkat kesulitan, dan bersainglah di Leaderboard global!</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn" style="border-radius: 50px; background: linear-gradient(135deg, #FFD700, #FFA500); color: #000;">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                    <a href="login.php" class="btn secondary" style="border-radius: 50px; background: transparent; border: 2px solid #6a11cb; color: var(--text-main);">Masuk</a>
                </div>
            </div>
            <div class="hero-image">
                <!-- Using a generic high-quality illustration placeholder from open-source UI libraries -->
                <img src="https://illustrations.popsy.co/amber/student-going-to-school.svg" alt="Hero Illustration">
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <h2 style="text-align: center; margin-bottom: 3rem; font-size: 2.5rem;">Kenapa Main di QuizKu?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-layer-group"></i>
                    <h3>Berbagai Kategori</h3>
                    <p>Dari Sains, Sejarah, Geografi, hingga Pop Culture. Semua ada di sini!</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-tachometer-alt"></i>
                    <h3>Tingkat Kesulitan</h3>
                    <p>Sesuaikan kemampuanmu dari tingkat Mudah, Sedang, hingga Sulit.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-trophy"></i>
                    <h3>Leaderboard Global</h3>
                    <p>Raih skor tertinggi dan buktikan kamu yang terpintar di dunia.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-moon"></i>
                    <h3>Dark Mode</h3>
                    <p>Mainkan kuis dengan nyaman di malam hari tanpa merusak mata.</p>
                </div>
            </div>
        </section>

        <footer style="text-align: center; padding: 2rem; color: var(--text-muted);">
            <p>&copy; <?php echo date('Y'); ?> QuizKu. All rights reserved.</p>
        </footer>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
