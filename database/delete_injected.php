<?php
require_once '../config/database.php';

$sql = "DELETE FROM questions WHERE explanation = 'Ini adalah soal suntikan otomatis yang ditambahkan oleh sistem.'";
if ($conn->query($sql)) {
    $deleted = $conn->affected_rows;
    echo "Berhasil menghapus $deleted soal suntikan dari database.";
} else {
    echo "Gagal menghapus soal: " . $conn->error;
}
?>
