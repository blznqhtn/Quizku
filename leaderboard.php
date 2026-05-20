<?php
session_start();
require_once 'config/database.php';

$where_clauses = [];
$params = [];
$types = '';

if (isset($_GET['category']) && $_GET['category'] !== '') {
    $where_clauses[] = "s.category_id = ?";
    $params[] = (int)$_GET['category'];
    $types .= 'i';
}
if (isset($_GET['difficulty']) && $_GET['difficulty'] !== '') {
    $where_clauses[] = "s.difficulty = ?";
    $params[] = $_GET['difficulty'];
    $types .= 's';
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

$query = "SELECT s.*, c.name as category_name, u.username 
          FROM scores s 
          JOIN categories c ON s.category_id = c.id 
          JOIN users u ON s.user_id = u.id 
          $where_sql 
          ORDER BY s.total_points DESC, s.time_taken ASC 
          LIMIT 50";

$stmt = $conn->prepare($query);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$categories = $conn->query("SELECT * FROM categories");
$page_title = 'Leaderboard - QuizKu';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Leaderboard</h2>
                <a href="dashboard.php" class="btn secondary" style="width: auto;">Kembali</a>
            </div>

            <form method="GET" style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                <select name="category" style="flex: 1;">
                    <option value="">-- Semua Kategori --</option>
                    <?php while($c = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <select name="difficulty" style="flex: 1;">
                    <option value="">-- Semua Level --</option>
                    <option value="easy" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'easy') ? 'selected' : ''; ?>>Mudah</option>
                    <option value="medium" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'medium') ? 'selected' : ''; ?>>Sedang</option>
                    <option value="hard" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'hard') ? 'selected' : ''; ?>>Sulit</option>
                </select>
                <button type="submit" class="btn" style="width: auto;">Filter</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Pemain</th>
                            <th>Kategori</th>
                            <th>Level</th>
                            <th>Skor</th>
                            <th>Waktu</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1;
                        while ($row = $result->fetch_assoc()): 
                            $minutes = floor($row['time_taken'] / 60);
                            $seconds = $row['time_taken'] % 60;
                            $style = '';
                            if ($rank == 1) $style = 'background: rgba(255, 215, 0, 0.2);';
                            elseif ($rank == 2) $style = 'background: rgba(192, 192, 192, 0.2);';
                            elseif ($rank == 3) $style = 'background: rgba(205, 127, 50, 0.2);';
                        ?>
                        <tr style="<?php echo $style; ?>">
                            <td><?php echo $rank; ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo ucfirst($row['difficulty']); ?></td>
                            <td><?php echo $row['total_points']; ?></td>
                            <td><?php echo sprintf("%02d:%02d", $minutes, $seconds); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['date_taken'])); ?></td>
                        </tr>
                        <?php 
                        $rank++;
                        endwhile; 
                        if ($result->num_rows == 0):
                        ?>
                        <tr><td colspan="7" style="text-align: center;">Belum ada skor yang tercatat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php require_once 'includes/footer.php'; ?>