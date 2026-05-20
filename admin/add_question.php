<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $query = "INSERT INTO questions (category_id, difficulty, question_text, image_url, option_a, option_b, option_c, option_d, option_e, correct_answer, explanation) 
              VALUES ($category_id, '$difficulty', '$question_text', '$image_url', '$option_a', '$option_b', '$option_c', '$option_d', '$option_e', '$correct_answer', '$explanation')";
    
    if ($conn->query($query)) {
        echo "<script>alert('Soal berhasil ditambahkan!'); window.location.href='questions.php';</script>";
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}

$categories = $conn->query("SELECT * FROM categories");
$is_admin = true;
$page_title = 'Tambah Pertanyaan - QuizKu';
require_once '../includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large">
            <div class="top-nav">
                <h2>Tambah Pertanyaan Baru</h2>
                <a href="questions.php" class="btn secondary" style="width: auto;">Batal</a>
            </div>

            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div style="display: flex; gap: 1rem;">
                    <div class="input-group" style="flex: 1;">
                        <label>Kategori</label>
                        <select name="category_id" required>
                            <?php while($c = $categories->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>Tingkat Kesulitan</label>
                        <select name="difficulty" required>
                            <option value="easy">Mudah</option>
                            <option value="medium">Sedang</option>
                            <option value="hard">Sulit</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label>Teks Pertanyaan</label>
                    <textarea name="question_text" rows="3" required></textarea>
                </div>

                <div class="input-group">
                    <label>URL Gambar (Opsional)</label>
                    <input type="text" name="image_url" placeholder="http://...">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label>Pilihan A</label>
                        <input type="text" name="option_a" required>
                    </div>
                    <div class="input-group">
                        <label>Pilihan B</label>
                        <input type="text" name="option_b" required>
                    </div>
                    <div class="input-group">
                        <label>Pilihan C</label>
                        <input type="text" name="option_c" required>
                    </div>
                    <div class="input-group">
                        <label>Pilihan D</label>
                        <input type="text" name="option_d" required>
                    </div>
                    <div class="input-group" style="grid-column: span 2;">
                        <label>Pilihan E (Opsional)</label>
                        <input type="text" name="option_e">
                    </div>
                </div>

                <div class="input-group">
                    <label>Jawaban Benar</label>
                    <select name="correct_answer" required>
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                        <option value="e">E</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Penjelasan (Opsional)</label>
                    <textarea name="explanation" rows="2"></textarea>
                </div>

                <button type="submit" class="btn">Simpan Soal</button>
            </form>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
