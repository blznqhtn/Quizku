<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $category_id = (int)$_POST['category_id'];
    $difficulty = $_POST['difficulty'];
    $question_text = $conn->real_escape_string($_POST['question_text']);
    $image_url = $conn->real_escape_string($_POST['image_url']);
    $option_a = $conn->real_escape_string($_POST['option_a']);
    $option_b = $conn->real_escape_string($_POST['option_b']);
    $option_c = $conn->real_escape_string($_POST['option_c']);
    $option_d = $conn->real_escape_string($_POST['option_d']);
    $option_e = $conn->real_escape_string($_POST['option_e']);
    $correct_answer = $_POST['correct_answer'];
    $explanation = $conn->real_escape_string($_POST['explanation']);

    $query = "UPDATE questions SET 
              category_id=$category_id, difficulty='$difficulty', question_text='$question_text', image_url='$image_url',
              option_a='$option_a', option_b='$option_b', option_c='$option_c', option_d='$option_d', option_e='$option_e',
              correct_answer='$correct_answer', explanation='$explanation' 
              WHERE id=$id";
    
    if ($conn->query($query)) {
        echo "<script>alert('Soal berhasil diperbarui!'); window.location.href='questions.php';</script>";
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}

$q_query = $conn->query("SELECT * FROM questions WHERE id=$id");
if ($q_query->num_rows == 0) {
    echo "Soal tidak ditemukan.";
    exit();
}
$q = $q_query->fetch_assoc();

$categories = $conn->query("SELECT * FROM categories");
$is_admin = true;
$page_title = 'Edit Pertanyaan - QuizKu';
require_once '../includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Edit Pertanyaan #<?php echo $id; ?></h2>
                <a href="questions.php" class="btn secondary" style="width: auto;">Batal</a>
            </div>

            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                
                <div style="display: flex; gap: 1rem;">
                    <div class="input-group" style="flex: 1;">
                        <label>Kategori</label>
                        <select name="category_id" required>
                            <?php while($c = $categories->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $q['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>Tingkat Kesulitan</label>
                        <select name="difficulty" required>
                            <option value="easy" <?php echo $q['difficulty'] == 'easy' ? 'selected' : ''; ?>>Mudah</option>
                            <option value="medium" <?php echo $q['difficulty'] == 'medium' ? 'selected' : ''; ?>>Sedang</option>
                            <option value="hard" <?php echo $q['difficulty'] == 'hard' ? 'selected' : ''; ?>>Sulit</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label>Teks Pertanyaan</label>
                    <textarea name="question_text" rows="3" required><?php echo htmlspecialchars($q['question_text']); ?></textarea>
                </div>

                <div class="input-group">
                    <label>URL Gambar (Opsional)</label>
                    <input type="text" name="image_url" value="<?php echo htmlspecialchars($q['image_url']); ?>" placeholder="http://...">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label>Pilihan A</label>
                        <input type="text" name="option_a" value="<?php echo htmlspecialchars($q['option_a']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Pilihan B</label>
                        <input type="text" name="option_b" value="<?php echo htmlspecialchars($q['option_b']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Pilihan C</label>
                        <input type="text" name="option_c" value="<?php echo htmlspecialchars($q['option_c']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Pilihan D</label>
                        <input type="text" name="option_d" value="<?php echo htmlspecialchars($q['option_d']); ?>" required>
                    </div>
                    <div class="input-group" style="grid-column: span 2;">
                        <label>Pilihan E (Opsional)</label>
                        <input type="text" name="option_e" value="<?php echo htmlspecialchars($q['option_e']); ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Jawaban Benar</label>
                    <select name="correct_answer" required>
                        <option value="a" <?php echo $q['correct_answer'] == 'a' ? 'selected' : ''; ?>>A</option>
                        <option value="b" <?php echo $q['correct_answer'] == 'b' ? 'selected' : ''; ?>>B</option>
                        <option value="c" <?php echo $q['correct_answer'] == 'c' ? 'selected' : ''; ?>>C</option>
                        <option value="d" <?php echo $q['correct_answer'] == 'd' ? 'selected' : ''; ?>>D</option>
                        <option value="e" <?php echo $q['correct_answer'] == 'e' ? 'selected' : ''; ?>>E</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Penjelasan (Opsional)</label>
                    <textarea name="explanation" rows="2"><?php echo htmlspecialchars($q['explanation']); ?></textarea>
                </div>

                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
