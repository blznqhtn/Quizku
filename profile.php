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

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'];

$query = "SELECT COUNT(*) as total_games, SUM(total_points) as total_points, SUM(time_taken) as total_time 
          FROM scores WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

$query_best = "SELECT c.name as category, MAX(s.total_points) as best_score 
               FROM scores s 
               JOIN categories c ON s.category_id = c.id 
               WHERE s.user_id = ? 
               GROUP BY s.category_id";
$stmt_best = $conn->prepare($query_best);
$stmt_best->bind_param("i", $user_id);
$stmt_best->execute();
$best_scores = $stmt_best->get_result();

$query_history = "SELECT s.total_points, s.difficulty, c.name as category, s.date_taken 
                  FROM scores s 
                  JOIN categories c ON s.category_id = c.id 
                  WHERE s.user_id = ? 
                  ORDER BY s.date_taken DESC LIMIT 5";
$stmt_hist = $conn->prepare($query_history);
$stmt_hist->bind_param("i", $user_id);
$stmt_hist->execute();
$history = $stmt_hist->get_result();

$page_title = 'Profil - QuizKu';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Profil <?php echo htmlspecialchars($username); ?></h2>
                <a href="dashboard.php" class="btn secondary" style="width: auto;">Kembali</a>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3><i class="fas fa-gamepad"></i> Kuis Dimainkan</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: #6a11cb;"><?php echo $stats['total_games'] ?: 0; ?></p>
                </div>
                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3><i class="fas fa-star"></i> Total Poin</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: #6a11cb;"><?php echo number_format($stats['total_points'] ?: 0); ?></p>
                </div>
                <div style="background: var(--bg-alt); padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3><i class="fas fa-clock"></i> Waktu Bermain</h3>
                    <p style="font-size: 2rem; font-weight: bold; color: #6a11cb;">
                        <?php 
                        $total_sec = $stats['total_time'] ?: 0;
                        $m = floor($total_sec / 60);
                        $s = $total_sec % 60;
                        echo $m > 0 ? "{$m}m {$s}s" : "{$s}s"; 
                        ?>
                    </p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <h3>Skor Terbaik per Kategori</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Skor Terbaik</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $best_scores->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo $row['best_score']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if($best_scores->num_rows == 0): ?>
                                <tr><td colspan="2" style="text-align: center;">Belum ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h3>Riwayat Terakhir</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Level</th>
                                    <th>Skor</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $history->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo ucfirst($row['difficulty']); ?></td>
                                    <td><?php echo $row['total_points']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['date_taken'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if($history->num_rows == 0): ?>
                                <tr><td colspan="4" style="text-align: center;">Belum ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require_once 'includes/footer.php'; ?>
