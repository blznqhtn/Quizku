# QuizKu

QuizKu adalah aplikasi kuis interaktif berbasis web yang dibangun menggunakan PHP, MySQL, HTML, CSS, dan JavaScript. Aplikasi ini dilengkapi dengan sistem manajemen soal untuk admin dan fitur permainan kuis interaktif untuk pengguna.

## Fitur Utama
- **Sistem Autentikasi:** Login dan Registrasi pengguna yang aman.
- **Manajemen Kuis (Admin):** Admin dapat menambah, mengedit, dan menghapus pertanyaan kuis beserta kategorinya.
- **Papan Peringkat (Leaderboard):** Menampilkan skor tertinggi dari para pemain untuk meningkatkan kompetisi.
- **Efek Suara Interaktif:** Terdapat audio feedback untuk jawaban yang benar atau salah, serta musik latar (background music).
- **Profil Pengguna:** Halaman profil untuk melihat riwayat dan statistik skor pemain.

## Teknologi yang Digunakan
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Backend:** PHP (Native)
- **Database:** MySQL

## Prasyarat
Pastikan Anda telah menginstal salah satu dari perangkat lunak server lokal berikut:
- [XAMPP](https://www.apachefriends.org/)
- [Laragon](https://laragon.org/)
- [WAMP](https://www.wampserver.com/en/)

## Panduan Instalasi
1. Clone repositori ini ke komputer lokal Anda:
   ```bash
   git clone https://github.com/blznqhtn/Quizku.git
   ```
2. Pindahkan folder proyek (`QuizKu`) ke direktori root server lokal Anda (misalnya `htdocs` untuk XAMPP atau `www` untuk Laragon).
3. Buka phpMyAdmin (biasanya di `http://localhost/phpmyadmin`) dan buat database baru bernama `quizbilzan`.
4. Impor file database yang telah disediakan, yang berlokasi di `database/quizbilzan.sql`, ke dalam database `quizbilzan` yang baru dibuat.
5. Konfigurasi pengaturan koneksi database (jika diperlukan) dengan membuka file `config/database.php` dan menyesuaikan kredensial (seperti *username* dan *password* default MySQL Anda).
6. Buka web browser Anda dan akses aplikasi melalui: 
   ```text
   http://localhost/QuizKu
   ```

## Struktur Direktori Utama
- `/admin` - Antarmuka khusus untuk administrator mengelola soal dan kuis.
- `/api` - Berisi script PHP untuk menangani permintaan *asynchronous* (misal: verifikasi jawaban).
- `/config` - File konfigurasi, seperti koneksi database.
- `/css` - Berisi file *styling* (style.css).
- `/database` - Menyimpan file skema database (.sql) dan skrip bantuan database lainnya.
- `/includes` - File layout atau komponen yang bisa digunakan kembali seperti header dan footer.
- `/js` - Logika *frontend* JavaScript.
- `/sounds` - Kumpulan aset file audio untuk melengkapi pengalaman pengguna saat bermain.
