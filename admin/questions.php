<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM questions WHERE id=$id");
}

$where_clauses = [];
$params = [];
$types = '';

if (isset($_GET['category']) && $_GET['category'] !== '') {
    $where_clauses[] = "q.category_id = ?";
    $params[] = (int)$_GET['category'];
    $types .= 'i';
}
if (isset($_GET['difficulty']) && $_GET['difficulty'] !== '') {
    $where_clauses[] = "q.difficulty = ?";
    $params[] = $_GET['difficulty'];
    $types .= 's';
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

$limit_val = isset($_GET['limit']) ? $_GET['limit'] : '50';
$limit_sql = ($limit_val === 'all') ? "" : "LIMIT " . (int)$limit_val;

$query = "SELECT q.id, q.question_text, q.difficulty, c.name as category 
          FROM questions q JOIN categories c ON q.category_id = c.id 
          $where_sql 
          ORDER BY q.id DESC 
          $limit_sql";

$stmt = $conn->prepare($query);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$questions = $stmt->get_result();

$categories = $conn->query("SELECT * FROM categories");
$is_admin = true;
$page_title = 'Kelola Pertanyaan - QuizKu';
require_once '../includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Kelola Pertanyaan</h2>
                <a href="index.php" class="btn secondary" style="width: auto;">Kembali</a>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <form method="GET" style="display: flex; gap: 1rem; flex: 1; align-items: center;">
                    <select name="category" style="width: auto; padding: 0.5rem;">
                        <option value="">Semua Kategori</option>
                        <?php while($c = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <select name="difficulty" style="width: auto; padding: 0.5rem;">
                        <option value="">Semua Level</option>
                        <option value="easy" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'easy') ? 'selected' : ''; ?>>Mudah</option>
                        <option value="medium" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'medium') ? 'selected' : ''; ?>>Sedang</option>
                        <option value="hard" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'hard') ? 'selected' : ''; ?>>Sulit</option>
                    </select>
                    <select name="limit" style="width: auto; padding: 0.5rem;">
                        <option value="5" <?php echo $limit_val == '5' ? 'selected' : ''; ?>>5 Baris</option>
                        <option value="10" <?php echo $limit_val == '10' ? 'selected' : ''; ?>>10 Baris</option>
                        <option value="20" <?php echo $limit_val == '20' ? 'selected' : ''; ?>>20 Baris</option>
                        <option value="50" <?php echo $limit_val == '50' ? 'selected' : ''; ?>>50 Baris</option>
                        <option value="all" <?php echo $limit_val == 'all' ? 'selected' : ''; ?>>Semua</option>
                    </select>
                    <button type="submit" class="btn" style="width: auto; padding: 0.5rem 1rem;">Filter</button>
                </form>

                <a href="add_question.php" class="btn" style="width: auto; background: #28a745;"><i class="fas fa-plus"></i> Tambah Soal</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kategori</th>
                            <th>Level</th>
                            <th>Pertanyaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($q = $questions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $q['id']; ?></td>
                            <td><?php echo htmlspecialchars($q['category']); ?></td>
                            <td><?php echo ucfirst($q['difficulty']); ?></td>
                            <td><?php echo htmlspecialchars(substr($q['question_text'], 0, 50)) . '...'; ?></td>
                            <td style="white-space: nowrap;">
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="edit_question.php?id=<?php echo $q['id']; ?>" class="btn secondary" style="padding: 0.5rem 0.75rem; width: auto; border-radius: 8px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="margin: 0;" onsubmit="return confirm('Yakin hapus?');">
                                        <input type="hidden" name="id" value="<?php echo $q['id']; ?>">
                                        <button type="submit" name="delete" class="btn danger" style="padding: 0.5rem 0.75rem; width: auto; border-radius: 8px;" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; 
                        if ($questions->num_rows == 0): ?>
                        <tr><td colspan="5" style="text-align: center;">Tidak ada pertanyaan ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
