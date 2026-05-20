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

$query = "SELECT * FROM categories";
$categories = $conn->query($query);
$page_title = 'Pengaturan Kuis - QuizKu';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box">
            <h2>Pengaturan Kuis</h2>
            <form action="quiz.php" method="POST">
                <div class="input-group">
                    <label>Kategori:</label>
                    <select name="category" required>
                        <?php while($c = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>Tingkat Kesulitan:</label>
                    <select name="difficulty" required>
                        <option value="easy">Mudah</option>
                        <option value="medium">Sedang</option>
                        <option value="hard">Sulit</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Jumlah Soal:</label>
                    <select name="num_questions" required>
                        <option value="5">5 Soal</option>
                        <option value="10">10 Soal</option>
                        <option value="15">15 Soal</option>
                        <option value="20">20 Soal</option>
                    </select>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn" style="flex: 2;">Mulai Quiz</button>
                    <a href="dashboard.php" class="btn secondary" style="flex: 1;">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php require_once 'includes/footer.php'; ?>