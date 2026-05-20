<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $conn->query("INSERT INTO categories (name) VALUES ('$name')");
        header('Location: categories.php');
        exit();
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM categories WHERE id=$id");
        header('Location: categories.php');
        exit();
    } elseif (isset($_POST['edit_submit'])) {
        $id = (int)$_POST['id'];
        $name = $conn->real_escape_string($_POST['name']);
        $conn->query("UPDATE categories SET name='$name' WHERE id=$id");
        header('Location: categories.php');
        exit();
    }
}

$categories = $conn->query("SELECT * FROM categories");
$is_admin = true;
$page_title = 'Kelola Kategori - QuizKu';
require_once '../includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Kelola Kategori</h2>
                <a href="index.php" class="btn secondary" style="width: auto;">Kembali</a>
            </div>

            <form method="POST" style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                <input type="text" name="name" placeholder="Nama Kategori Baru" required style="flex: 1;">
                <button type="submit" name="add" class="btn" style="width: auto;">Tambah</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($c = $categories->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $c['id']; ?></td>
                            <?php if (isset($_GET['edit']) && $_GET['edit'] == $c['id']): ?>
                                <td colspan="2">
                                    <form method="POST" style="display:flex; gap:0.5rem; width:100%; margin: 0; align-items: center;">
                                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                        <input type="text" name="name" value="<?php echo htmlspecialchars($c['name']); ?>" required style="flex:1; padding:0.5rem; margin-bottom: 0;">
                                        <button type="submit" name="edit_submit" class="btn" style="padding: 0.5rem 0.75rem; width: auto; background: #28a745; border-radius: 8px;" title="Simpan">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <a href="categories.php" class="btn secondary" style="padding: 0.5rem 0.75rem; width: auto; border-radius: 8px;" title="Batal">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </form>
                                </td>
                            <?php else: ?>
                                <td><?php echo htmlspecialchars($c['name']); ?></td>
                                <td style="white-space: nowrap;">
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="?edit=<?php echo $c['id']; ?>" class="btn secondary" style="padding: 0.5rem 0.75rem; width: auto; border-radius: 8px;" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" style="margin: 0;" onsubmit="return confirm('Yakin hapus kategori ini beserta semua soal di dalamnya?');">
                                            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                            <button type="submit" name="delete" class="btn danger" style="padding: 0.5rem 0.75rem; width: auto; border-radius: 8px;" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
