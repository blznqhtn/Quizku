<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] === 'admin') {
    header('Location: admin/index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: settings.php');
    exit();
}

$category_id = (int)$_POST['category'];
$difficulty = $_POST['difficulty'];
$num_questions = (int)$_POST['num_questions'];

$query = "SELECT id, question_text, image_url, option_a, option_b, option_c, option_d, option_e 
          FROM questions WHERE category_id = ? AND difficulty = ? ORDER BY RAND() LIMIT ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("isi", $category_id, $difficulty, $num_questions);
$stmt->execute();
$result = $stmt->get_result();
$questions = $result->fetch_all(MYSQLI_ASSOC);

if (count($questions) == 0) {
    echo "<script>alert('Belum ada soal untuk kategori ini!'); window.location.href='settings.php';</script>";
    exit();
}

if (count($questions) < $num_questions) {
    $available = count($questions);
    echo "<script>alert('Maaf, soal tidak cukup! Anda meminta $num_questions soal, tapi hanya tersedia $available soal untuk kategori dan level ini.'); window.location.href='settings.php';</script>";
    exit();
}

$points_per_question = 100 / count($questions);

$_SESSION['quiz'] = [
    'category_id' => $category_id,
    'difficulty' => $difficulty,
    'total' => count($questions),
    'score' => 0,
    'correct' => 0,
    'points_per_question' => $points_per_question,
    'start_time' => time(),
    'answered' => []
];

$page_title = 'Quiz Time - QuizKu';
require_once 'includes/header.php';
?>
    <div class="container fade-in">
        <div class="box large" id="quiz-section">
            <div class="progress-bar">
                <div class="progress" style="width: 0%;"></div>
            </div>
            <div class="quiz-info">
                <span>Soal <span id="current-question">1</span>/<?php echo count($questions); ?></span>
                <span style="color: #6a11cb;">Waktu: <span id="time">30</span>s</span>
            </div>

            <div id="question-container" style="margin-bottom: 2rem;"></div>
            <div class="options-container"></div>
            
            <div id="explanation-box" class="explanation-box"></div>
            
            <button id="next-btn" class="btn" style="margin-top: 1rem; display: none;">Lanjut</button>
        </div>
    </div>
    
    <audio id="correct-sound" src="sounds/correctanswer.mp3"></audio>
    <audio id="wrong-sound" src="sounds/wronganswer.mp3"></audio>

    <script>
        const questions = <?php echo json_encode($questions); ?>;
        let currentIndex = 0;
        let timer;
        let isAnswering = false;

        function startTimer() {
            clearInterval(timer);
            let timeLeft = 30;
            document.getElementById('time').textContent = timeLeft;
            
            timer = setInterval(() => {
                timeLeft--;
                document.getElementById('time').textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    submitAnswer('');
                }
            }, 1000);
        }

        function loadQuestion() {
            isAnswering = false;
            document.getElementById('next-btn').style.display = 'none';
            document.getElementById('explanation-box').classList.remove('show');
            
            const q = questions[currentIndex];
            document.getElementById('current-question').textContent = currentIndex + 1;
            
            const progress = (currentIndex / questions.length) * 100;
            document.querySelector('.progress').style.width = `${progress}%`;

            let qHtml = `<h2>${q.question_text}</h2>`;
            if(q.image_url) qHtml += `<img src="${q.image_url}" style="max-width:100%; border-radius:10px;">`;
            document.getElementById('question-container').innerHTML = qHtml;

            const opts = ['a', 'b', 'c', 'd', 'e'].map(l => ({letter: l, text: q['option_'+l]}));
            
            const optContainer = document.querySelector('.options-container');
            optContainer.innerHTML = '';
            
            opts.forEach(o => {
                const btn = document.createElement('button');
                btn.className = 'option-btn';
                btn.textContent = o.text;
                btn.onclick = () => submitAnswer(o.letter, btn);
                btn.dataset.letter = o.letter;
                optContainer.appendChild(btn);
            });
            
            startTimer();
        }

        function submitAnswer(letter, btnClicked = null) {
            if(isAnswering) return;
            isAnswering = true;
            clearInterval(timer);
            
            const q = questions[currentIndex];
            const buttons = document.querySelectorAll('.option-btn');
            buttons.forEach(b => b.disabled = true);
            
            const formData = new FormData();
            formData.append('question_id', q.id);
            formData.append('answer', letter);

            fetch('api/check_answer.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.correct) {
                    if(btnClicked) btnClicked.classList.add('correct');
                    document.getElementById('correct-sound').play().catch(e=>{});
                } else {
                    if(btnClicked) btnClicked.classList.add('incorrect');
                    buttons.forEach(b => {
                        if(b.dataset.letter === data.correct_answer) b.classList.add('correct');
                    });
                    document.getElementById('wrong-sound').play().catch(e=>{});
                }
                
                const expBox = document.getElementById('explanation-box');
                expBox.innerHTML = `<strong>Penjelasan:</strong><br>${data.explanation}`;
                expBox.classList.add('show');
                
                document.getElementById('next-btn').style.display = 'block';
            });
        }

        document.getElementById('next-btn').onclick = () => {
            currentIndex++;
            if(currentIndex < questions.length) {
                loadQuestion();
            } else {
                window.location.href = 'save-score.php';
            }
        };

        loadQuestion();
    </script>
<?php require_once 'includes/footer.php'; ?>