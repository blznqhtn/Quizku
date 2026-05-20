-- Database Creation
CREATE DATABASE IF NOT EXISTS quizbilzan;
USE quizbilzan;

-- Table Structure for Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Table Structure for Questions
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL,
    question_text TEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    option_a TEXT NOT NULL,
    option_b TEXT NOT NULL,
    option_c TEXT NOT NULL,
    option_d TEXT NOT NULL,
    option_e TEXT NOT NULL,
    correct_answer CHAR(1) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Table Structure for Scores
CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    difficulty VARCHAR(20) NOT NULL,
    total_questions INT NOT NULL,
    correct_answers INT NOT NULL,
    total_points DECIMAL(5,2) NOT NULL,
    time_taken INT NOT NULL,
    date_taken TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Categories
INSERT INTO categories (name) VALUES 
('Pengetahuan Umum'),
('Sains'),
('Sejarah'),
('Teknologi');

-- Questions
INSERT INTO questions (category_id, difficulty, question_text, option_a, option_b, option_c, option_d, option_e, correct_answer) VALUES
-- Pengetahuan Umum - Easy
(1, 'easy', 'Ibukota negara Indonesia adalah?', 'Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Bali', 'a'),
(1, 'easy', 'Benua terbesar di dunia?', 'Afrika', 'Eropa', 'Asia', 'Amerika', 'Australia', 'c'),
(1, 'easy', 'Warna bendera negara Indonesia?', 'Putih Merah', 'Merah Putih', 'Merah Biru', 'Kuning Hijau', 'Hitam Putih', 'b'),
(1, 'easy', 'Bahasa resmi negara Indonesia?', 'Jawa', 'Sunda', 'Indonesia', 'Melayu', 'Inggris', 'c'),
(1, 'easy', 'Mata uang negara Jepang?', 'Won', 'Yuan', 'Baht', 'Yen', 'Dollar', 'd'),
(1, 'easy', 'Hewan darat tercepat di dunia?', 'Singa', 'Cheetah', 'Kuda', 'Harimau', 'Macan Tutul', 'b'),
(1, 'easy', 'Candi Buddha terbesar di Indonesia?', 'Prambanan', 'Borobudur', 'Mendut', 'Sewu', 'Kalasan', 'b'),
(1, 'easy', 'Gunung tertinggi di dunia?', 'Everest', 'Kilimanjaro', 'Fuji', 'Jayawijaya', 'Alpen', 'a'),
(1, 'easy', 'Nama planet yang kita tinggali?', 'Mars', 'Venus', 'Bumi', 'Jupiter', 'Saturnus', 'c'),
(1, 'easy', 'Berapa jumlah provinsi di Indonesia saat ini (2023)?', '34', '38', '33', '37', '35', 'b'),

-- Pengetahuan Umum - Medium
(1, 'medium', 'Siapa penemu bola lampu pijar?', 'Nikola Tesla', 'Thomas Alva Edison', 'Albert Einstein', 'Alexander Graham Bell', 'Isaac Newton', 'b'),
(1, 'medium', 'Samudra terluas di dunia?', 'Hindia', 'Atlantik', 'Pasifik', 'Arktik', 'Antartika', 'c'),
(1, 'medium', 'Negara terkecil di dunia?', 'Monaco', 'Vatikan', 'Nauru', 'Tuvalu', 'San Marino', 'b'),
(1, 'medium', 'Ibukota negara Australia?', 'Sydney', 'Melbourne', 'Canberra', 'Perth', 'Brisbane', 'c'),
(1, 'medium', 'Simbol kimia untuk emas?', 'Ag', 'Au', 'Fe', 'Cu', 'Pb', 'b'),
(1, 'medium', 'Lukisan Monalisa dibuat oleh?', 'Vincent van Gogh', 'Pablo Picasso', 'Leonardo da Vinci', 'Michelangelo', 'Claude Monet', 'c'),
(1, 'medium', 'Berapa jumlah tulang pada tubuh manusia dewasa normal?', '206', '208', '210', '300', '150', 'a'),
(1, 'medium', 'Sungai terpanjang di dunia?', 'Amazon', 'Nil', 'Yangtze', 'Mississippi', 'Mekong', 'b'),
(1, 'medium', 'Binatang mamalia laut terbesar?', 'Hiu Paus', 'Paus Biru', 'Orca', 'Lumba-lumba', 'Paus Sperma', 'b'),
(1, 'medium', 'Siapa penulis novel Laskar Pelangi?', 'Andrea Hirata', 'Tere Liye', 'Raditya Dika', 'Pramoedya Ananta Toer', 'Habiburrahman El Shirazy', 'a'),

-- Pengetahuan Umum - Hard
(1, 'hard', 'Negara manakah yang memiliki jumlah pulau terbanyak di dunia?', 'Indonesia', 'Filipina', 'Swedia', 'Kanada', 'Finlandia', 'c'),
(1, 'hard', 'Apa nama mata uang dari negara Swiss?', 'Euro', 'Krone', 'Franc', 'Pound', 'Dolar', 'c'),
(1, 'hard', 'Organisasi kesehatan dunia (WHO) bermarkas di kota mana?', 'New York', 'Jenewa', 'Paris', 'London', 'Wina', 'b'),
(1, 'hard', 'Gunung tertinggi di tata surya terdapat di planet mana?', 'Bumi', 'Venus', 'Mars', 'Jupiter', 'Saturnus', 'c'),
(1, 'hard', 'Apa bahasa dengan penutur asli terbanyak di dunia?', 'Inggris', 'Spanyol', 'Mandarin', 'Hindi', 'Arab', 'c'),
(1, 'hard', 'Siapa pelukis terkenal The Starry Night?', 'Claude Monet', 'Leonardo da Vinci', 'Vincent van Gogh', 'Pablo Picasso', 'Salvador Dali', 'c'),
(1, 'hard', 'Apa nama asli dari Pahlawan Nasional Pangeran Diponegoro?', 'Raden Mas Said', 'Raden Mas Ontowiryo', 'Raden Mas Syahid', 'Raden Mas Rangsang', 'Raden Mas Jolang', 'b'),
(1, 'hard', 'Di mana letak palung terdalam di dunia?', 'Samudra Hindia', 'Samudra Atlantik', 'Samudra Pasifik', 'Laut Merah', 'Laut Karibia', 'c'),
(1, 'hard', 'Berapa lama Perang Seratus Tahun berlangsung?', '100 tahun', '116 tahun', '99 tahun', '105 tahun', '120 tahun', 'b'),
(1, 'hard', 'Unsur kimia manakah yang memiliki titik lebur tertinggi?', 'Osmium', 'Tungsten', 'Karbon', 'Rhenium', 'Tantalum', 'b'),

-- Sains - Easy
(2, 'easy', 'Pusat tata surya kita adalah?', 'Bumi', 'Bulan', 'Matahari', 'Bintang', 'Mars', 'c'),
(2, 'easy', 'Proses tumbuhan membuat makanan sendiri disebut?', 'Respirasi', 'Fotosintesis', 'Transpirasi', 'Evaporasi', 'Kondensasi', 'b'),
(2, 'easy', 'Hewan yang memakan tumbuhan disebut?', 'Karnivora', 'Herbivora', 'Omnivora', 'Insektivora', 'Predator', 'b'),
(2, 'easy', 'Gas yang kita hirup untuk bernapas adalah?', 'Karbon Dioksida', 'Nitrogen', 'Oksigen', 'Helium', 'Hidrogen', 'c'),
(2, 'easy', 'Air membeku pada suhu berapa derajat Celcius?', '0', '100', '-10', '50', '10', 'a'),
(2, 'easy', 'Satelit alami bumi adalah?', 'Matahari', 'Bintang', 'Meteor', 'Bulan', 'Komet', 'd'),
(2, 'easy', 'Planet terdekat dengan Matahari adalah?', 'Venus', 'Bumi', 'Mars', 'Merkurius', 'Jupiter', 'd'),
(2, 'easy', 'Bagian tumbuhan yang berada di dalam tanah?', 'Daun', 'Batang', 'Bunga', 'Buah', 'Akar', 'e'),
(2, 'easy', 'Hewan yang dapat hidup di air dan di darat disebut?', 'Mamalia', 'Reptil', 'Amfibi', 'Ikan', 'Burung', 'c'),
(2, 'easy', 'Benda langit yang memancarkan cahaya sendiri?', 'Planet', 'Satelit', 'Komet', 'Bintang', 'Meteor', 'd'),

-- Sains - Medium
(2, 'medium', 'Apa simbol kimia untuk air?', 'CO2', 'H2O', 'O2', 'NaCl', 'CH4', 'b'),
(2, 'medium', 'Gaya yang menarik benda ke pusat bumi disebut?', 'Gaya Magnet', 'Gaya Gesek', 'Gaya Gravitasi', 'Gaya Pegas', 'Gaya Listrik', 'c'),
(2, 'medium', 'Organ tubuh yang berfungsi memompa darah?', 'Paru-paru', 'Ginjal', 'Jantung', 'Hati', 'Lambung', 'c'),
(2, 'medium', 'Vitamin yang banyak terdapat pada buah jeruk?', 'Vitamin A', 'Vitamin B', 'Vitamin C', 'Vitamin D', 'Vitamin E', 'c'),
(2, 'medium', 'Siapa penemu teori relativitas?', 'Isaac Newton', 'Albert Einstein', 'Galileo Galilei', 'Stephen Hawking', 'Nikola Tesla', 'b'),
(2, 'medium', 'Satuan pengukur kuat arus listrik adalah?', 'Volt', 'Watt', 'Ampere', 'Ohm', 'Joule', 'c'),
(2, 'medium', 'Lapisan atmosfer tempat terjadinya cuaca adalah?', 'Stratosfer', 'Mesosfer', 'Troposfer', 'Termosfer', 'Eksosfer', 'c'),
(2, 'medium', 'Penyakit yang disebabkan oleh kekurangan sel darah merah?', 'Leukemia', 'Hipertensi', 'Anemia', 'Hemofilia', 'Diabetes', 'c'),
(2, 'medium', 'Partikel terkecil dari suatu unsur disebut?', 'Molekul', 'Sel', 'Atom', 'Elektron', 'Proton', 'c'),
(2, 'medium', 'Proses perubahan wujud dari padat menjadi gas disebut?', 'Mencair', 'Membeku', 'Menguap', 'Menyublim', 'Mengembun', 'd'),

-- Sains - Hard
(2, 'hard', 'Apa nama enzim yang terdapat di dalam air liur yang memecah amilum?', 'Pepsin', 'Lipase', 'Amilase', 'Tripsin', 'Renin', 'c'),
(2, 'hard', 'Gelombang elektromagnetik yang memiliki panjang gelombang terpendek?', 'Sinar Gamma', 'Sinar-X', 'Ultraviolet', 'Cahaya Tampak', 'Inframerah', 'a'),
(2, 'hard', 'Hukum termodinamika kedua menyatakan bahwa entropi alam semesta akan selalu?', 'Menurun', 'Tetap', 'Meningkat', 'Nol', 'Berfluktuasi', 'c'),
(2, 'hard', 'Proses pembelahan sel yang menghasilkan sel gamet disebut?', 'Mitosis', 'Meiosis', 'Amitosis', 'Kloning', 'Fragmentasi', 'b'),
(2, 'hard', 'Partikel subatomik yang tidak memiliki muatan listrik adalah?', 'Proton', 'Elektron', 'Neutron', 'Positron', 'Quark', 'c'),
(2, 'hard', 'Penemu struktur molekul DNA spiral ganda bersama Watson?', 'Rosalind Franklin', 'Francis Crick', 'Gregor Mendel', 'Charles Darwin', 'Louis Pasteur', 'b'),
(2, 'hard', 'Apa nama kelenjar yang disebut sebagai "master gland" dalam tubuh manusia?', 'Tiroid', 'Adrenal', 'Pituitari', 'Pankreas', 'Pineal', 'c'),
(2, 'hard', 'Konstanta Planck dilambangkan dengan huruf?', 'c', 'k', 'G', 'h', 'R', 'd'),
(2, 'hard', 'Proses pembuatan asam sulfat dalam industri dikenal dengan proses?', 'Haber-Bosch', 'Kontak', 'Bessemer', 'Hall-Heroult', 'Ostwald', 'b'),
(2, 'hard', 'Siapa yang pertama kali mengklasifikasikan golongan darah ABO?', 'Alexander Fleming', 'Karl Landsteiner', 'Edward Jenner', 'Jonas Salk', 'Robert Koch', 'b'),

-- Sejarah - Easy
(3, 'easy', 'Indonesia merdeka pada tanggal?', '17 Agustus 1945', '1 Juni 1945', '28 Oktober 1928', '10 November 1945', '20 Mei 1908', 'a'),
(3, 'easy', 'Kerajaan Islam pertama di Indonesia?', 'Demak', 'Mataram Islam', 'Samudera Pasai', 'Aceh', 'Ternate', 'c'),
(3, 'easy', 'Siapa yang menjahit Bendera Sang Saka Merah Putih?', 'R.A. Kartini', 'Cut Nyak Dien', 'Fatmawati', 'Megawati', 'Dewi Sartika', 'c'),
(3, 'easy', 'Siapa Bapak Proklamator Indonesia?', 'Soekarno - Hatta', 'Soeharto - B.J. Habibie', 'Jenderal Sudirman', 'Ki Hajar Dewantara', 'Pangeran Diponegoro', 'a'),
(3, 'easy', 'Sumpah Pemuda diikrarkan pada tahun?', '1945', '1928', '1908', '1965', '1998', 'b'),
(3, 'easy', 'Nama Pahlawan Nasional wanita dari Aceh yang terkenal gigih?', 'R.A. Kartini', 'Cut Nyak Dien', 'Martha Christina Tiahahu', 'Nyi Ageng Serang', 'Dewi Sartika', 'b'),
(3, 'easy', 'Penjajahan Belanda di Indonesia berlangsung selama kurang lebih?', '3.5 tahun', '350 tahun', '35 tahun', '300 tahun', '400 tahun', 'b'),
(3, 'easy', 'Teks proklamasi dibacakan di Jalan?', 'Pegangsaan Timur 56', 'Imam Bonjol No 1', 'Merdeka Barat', 'Thamrin', 'Sudirman', 'a'),
(3, 'easy', 'Siapa bapak pendidikan nasional Indonesia?', 'Ki Hajar Dewantara', 'Moh. Yamin', 'Soepomo', 'Ahmad Dahlan', 'Hasyim Asyari', 'a'),
(3, 'easy', 'Organisasi pergerakan nasional pertama di Indonesia?', 'Sarekat Islam', 'Budi Utomo', 'Indische Partij', 'PNI', 'Muhammadiyah', 'b'),

-- Sejarah - Medium
(3, 'medium', 'Perang Dunia II berakhir pada tahun?', '1942', '1945', '1918', '1939', '1950', 'b'),
(3, 'medium', 'Siapa pendiri Kerajaan Majapahit?', 'Hayam Wuruk', 'Gajah Mada', 'Raden Wijaya', 'Ken Arok', 'Airlangga', 'c'),
(3, 'medium', 'Prasasti Yupa merupakan peninggalan kerajaan?', 'Tarumanegara', 'Kutai', 'Sriwijaya', 'Kediri', 'Singasari', 'b'),
(3, 'medium', 'BPUPKI dalam bahasa Jepang disebut?', 'Dokuritsu Junbi Inkai', 'Dokuritsu Junbi Cosakai', 'Heiho', 'PETA', 'Keibodan', 'b'),
(3, 'medium', 'Sistem tanam paksa di Indonesia diusulkan oleh?', 'Daendels', 'Raffles', 'Van den Bosch', 'J.P. Coen', 'Cornelis de Houtman', 'c'),
(3, 'medium', 'Kota tempat dijatuhkannya bom atom pertama kali pada Perang Dunia II?', 'Nagasaki', 'Hiroshima', 'Tokyo', 'Kyoto', 'Osaka', 'b'),
(3, 'medium', 'Penulis kitab Sutasoma adalah?', 'Mpu Prapanca', 'Mpu Tantular', 'Mpu Sedah', 'Mpu Panuluh', 'Mpu Kanwa', 'b'),
(3, 'medium', 'Jenderal dari Prancis yang terkenal dengan menaklukkan daratan Eropa?', 'Louis XIV', 'Napoleon Bonaparte', 'Charles de Gaulle', 'Charlemagne', 'Joan of Arc', 'b'),
(3, 'medium', 'Dinasti apa yang membangun Tembok Besar Cina secara masif?', 'Han', 'Tang', 'Ming', 'Qin', 'Song', 'd'),
(3, 'medium', 'Peradaban kuno yang berkembang di lembah Sungai Nil?', 'Mesopotamia', 'India', 'Mesir Kuno', 'Yunani', 'Inca', 'c'),

-- Sejarah - Hard
(3, 'hard', 'Kapan meletusnya Revolusi Prancis yang ditandai dengan penyerbuan Bastille?', '1776', '1789', '1812', '1848', '1917', 'b'),
(3, 'hard', 'Perjanjian yang mengakhiri Perang Dunia I adalah?', 'Perjanjian Versailles', 'Perjanjian Tordesillas', 'Perjanjian Westphalia', 'Perjanjian Utrecht', 'Perjanjian Paris', 'a'),
(3, 'hard', 'Raja terbesar dari Kerajaan Sriwijaya yang membawa masa kejayaannya?', 'Dapunta Hyang', 'Balaputradewa', 'Sanggrama Wijayatunggawarman', 'Sri Jayanasa', 'Samaratungga', 'b'),
(3, 'hard', 'Siapa firaun wanita terkenal yang memerintah Mesir Kuno dari Dinasti ke-18?', 'Nefertiti', 'Cleopatra', 'Hatshepsut', 'Sobekneferu', 'Twosret', 'c'),
(3, 'hard', 'Pertempuran Waterloo yang menandai kekalahan terakhir Napoleon terjadi tahun?', '1805', '1812', '1815', '1821', '1830', 'c'),
(3, 'hard', 'Penjelajah Portugal yang pertama menemukan jalur laut dari Eropa ke India?', 'Christopher Columbus', 'Ferdinand Magellan', 'Vasco da Gama', 'Bartolomeu Dias', 'James Cook', 'c'),
(3, 'hard', 'Kaisar Romawi yang memindahkan ibukota kekaisaran ke Byzantium?', 'Julius Caesar', 'Augustus', 'Nero', 'Trajan', 'Konstantin I', 'e'),
(3, 'hard', 'Pemberontakan yang dipimpin oleh mantan budak gladiator Spartacus melawan?', 'Yunani', 'Romawi', 'Persia', 'Mesir', 'Kartago', 'b'),
(3, 'hard', 'Revolusi Industri pertama kali dimulai di negara mana pada abad ke-18?', 'Amerika Serikat', 'Prancis', 'Jerman', 'Inggris', 'Rusia', 'd'),
(3, 'hard', 'Konferensi Asia Afrika (KAA) pertama diselenggarakan di Bandung pada tahun?', '1955', '1960', '1965', '1945', '1950', 'a'),

-- Teknologi - Easy
(4, 'easy', 'Perangkat lunak utama yang mengendalikan perangkat keras komputer?', 'Microsoft Word', 'Browser', 'Sistem Operasi', 'Antivirus', 'Game', 'c'),
(4, 'easy', 'Apa singkatan dari WWW dalam alamat internet?', 'World Wide Web', 'World Web Wide', 'Web World Wide', 'World Window Web', 'Word Wide Web', 'a'),
(4, 'easy', 'Bagian dari komputer yang berfungsi untuk mengetik?', 'Mouse', 'Monitor', 'Keyboard', 'Printer', 'Speaker', 'c'),
(4, 'easy', 'Platform media sosial yang dulunya berlogo burung biru?', 'Facebook', 'Instagram', 'Twitter', 'WhatsApp', 'TikTok', 'c'),
(4, 'easy', 'Apa kepanjangan dari PC?', 'Personal Computer', 'Private Computer', 'Public Computer', 'Portable Computer', 'Primary Computer', 'a'),
(4, 'easy', 'Alat untuk menghubungkan perangkat ke jaringan internet nirkabel?', 'Flashdisk', 'Router', 'VGA Card', 'Sound Card', 'RAM', 'b'),
(4, 'easy', 'Perusahaan teknologi pembuat perangkat iPhone?', 'Samsung', 'Microsoft', 'Google', 'Apple', 'Sony', 'd'),
(4, 'easy', 'Mesin pencari paling populer di dunia saat ini?', 'Yahoo', 'Bing', 'Google', 'DuckDuckGo', 'Baidu', 'c'),
(4, 'easy', 'Hardware yang berfungsi menampilkan antarmuka/gambar pada komputer?', 'Keyboard', 'Mouse', 'Monitor', 'Printer', 'Scanner', 'c'),
(4, 'easy', 'Tempat menyimpan data digital eksternal yang praktis dibawa?', 'Hardisk Internal', 'Flashdisk', 'RAM', 'ROM', 'Motherboard', 'b'),

-- Teknologi - Medium
(4, 'medium', 'Bahasa pemrograman untuk membuat halaman web menjadi interaktif?', 'HTML', 'CSS', 'JavaScript', 'Python', 'C++', 'c'),
(4, 'medium', 'Apa kepanjangan dari RAM?', 'Read Access Memory', 'Random Access Memory', 'Real Access Memory', 'Run Access Memory', 'Read And Memory', 'b'),
(4, 'medium', 'Mata uang kripto pertama dan paling populer di dunia?', 'Ethereum', 'Dogecoin', 'Bitcoin', 'Ripple', 'Litecoin', 'c'),
(4, 'medium', 'Siapa pendiri perusahaan Microsoft?', 'Steve Jobs', 'Mark Zuckerberg', 'Bill Gates', 'Elon Musk', 'Jeff Bezos', 'c'),
(4, 'medium', 'Singkatan dari AI dalam bidang teknologi?', 'Automated Intelligence', 'Artificial Intelligence', 'Advanced Intelligence', 'Applied Intelligence', 'Absolute Intelligence', 'b'),
(4, 'medium', 'Sistem operasi mobile buatan Google?', 'iOS', 'Windows Phone', 'Symbian', 'Android', 'BlackBerry OS', 'd'),
(4, 'medium', 'Apa fungsi utama dari prosesor (CPU)?', 'Menyimpan data', 'Menampilkan gambar', 'Memproses data', 'Mengetik', 'Mencetak dokumen', 'c'),
(4, 'medium', 'Perusahaan pembuat prosesor komputer (CPU) terkemuka selain AMD?', 'Nvidia', 'Intel', 'Asus', 'Corsair', 'Seagate', 'b'),
(4, 'medium', 'Teknologi jaringan nirkabel lokal sering disebut dengan?', 'Bluetooth', 'LAN', 'Wi-Fi', 'NFC', '5G', 'c'),
(4, 'medium', 'Layanan Cloud Storage milik Google bernama?', 'OneDrive', 'Dropbox', 'iCloud', 'Google Drive', 'Box', 'd'),

-- Teknologi - Hard
(4, 'hard', 'Hukum Moore menyatakan jumlah transistor pada sirkuit terpadu berlipat ganda setiap?', '1 tahun', '18-24 bulan', '3 tahun', '5 tahun', '10 tahun', 'b'),
(4, 'hard', 'Pada model jaringan komputer OSI terdapat berapa layer?', '5', '6', '7', '8', '9', 'c'),
(4, 'hard', 'Siapa yang sering dianggap sebagai programmer komputer pertama di dunia?', 'Charles Babbage', 'Alan Turing', 'Ada Lovelace', 'Grace Hopper', 'John von Neumann', 'c'),
(4, 'hard', 'Protokol keamanan yang digunakan untuk komunikasi web aman (pengganti SSL)?', 'SSH', 'TLS', 'FTP', 'HTTP', 'IPsec', 'b'),
(4, 'hard', 'Bahasa pemrograman yang dikembangkan Apple untuk menggantikan Objective-C?', 'Kotlin', 'Go', 'Rust', 'Swift', 'Scala', 'd'),
(4, 'hard', 'Serangan siber membanjiri server dengan lalu lintas internet agar sistem lumpuh?', 'Phishing', 'Malware', 'Ransomware', 'DDoS', 'SQL Injection', 'd'),
(4, 'hard', 'Pada tahun berapa World Wide Web (WWW) ditemukan oleh Tim Berners-Lee?', '1985', '1989', '1995', '2000', '1991', 'b'),
(4, 'hard', 'Unit terkecil dari informasi kuantum dalam komputasi kuantum disebut?', 'Bit', 'Byte', 'Qubit', 'Flop', 'Node', 'c'),
(4, 'hard', 'Siapa penemu mouse komputer pertama pada tahun 1960-an?', 'Douglas Engelbart', 'Steve Wozniak', 'Bill Gates', 'Vint Cerf', 'Tim Berners-Lee', 'a'),
(4, 'hard', 'Algoritma enkripsi asimetris yang populer berdasarkan faktorisasi bilangan prima?', 'AES', 'DES', 'RSA', 'SHA-256', 'MD5', 'c');
