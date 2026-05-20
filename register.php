<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = 'Password tidak cocok.';
    } else {
        $check = $conn->query("SELECT id FROM users WHERE username='$username' OR email='$email'");
        if ($check->num_rows > 0) {
            $error = 'Username atau Email sudah terdaftar.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            if ($stmt->execute()) {
                $success = 'Pendaftaran berhasil. Silakan <a href="login.php">Login</a>';
            } else {
                $error = 'Terjadi kesalahan sistem.';
            }
        }
    }
}

$page_title = 'Register - QuizKu';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box">
            <div class="top-nav">
                <h2>Daftar Akun Baru</h2>
                <a href="index.php" class="btn secondary" style="width: auto; padding: 0.5rem 1rem; border-radius: 8px;"><i class="fas fa-home"></i> Beranda</a>
            </div>
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php else: ?>
            <form action="register.php" method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="input-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn">Daftar</button>
            </form>
            <?php endif; ?>
            <div class="auth-links">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>
    </div>
<?php require_once 'includes/footer.php'; ?>
