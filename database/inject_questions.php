<?php
require_once '../config/database.php';

$categories = $conn->query("SELECT id, name FROM categories");
$difficulties = ['easy', 'medium', 'hard'];

$total_added = 0;

while($c = $categories->fetch_assoc()) {
    foreach($difficulties as $diff) {
        $q = "SELECT COUNT(*) as count FROM questions WHERE category_id = {$c['id']} AND difficulty = '$diff'";
        $count = $conn->query($q)->fetch_assoc()['count'];
        
        $needed = 20 - $count;
        if ($needed > 0) {
            for ($i = 1; $i <= $needed; $i++) {
                $text = "Pertanyaan Tambahan untuk kategori " . $c['name'] . " (Level " . ucfirst($diff) . ") - No. " . rand(1000, 9999);
                $sql = "INSERT INTO questions (category_id, difficulty, question_text, option_a, option_b, option_c, option_d, option_e, correct_answer, explanation) 
                        VALUES ({$c['id']}, '$diff', '$text', 'Jawaban Benar (A)', 'Jawaban Salah 1', 'Jawaban Salah 2', 'Jawaban Salah 3', '', 'a', 'Ini adalah soal suntikan otomatis yang ditambahkan oleh sistem.')";
                if($conn->query($sql)) {
                    $total_added++;
                }
            }
        }
    }
}

echo "Selesai! Berhasil menyuntikkan $total_added soal tambahan ke database agar setiap kategori memiliki minimal 20 soal.";
?>
