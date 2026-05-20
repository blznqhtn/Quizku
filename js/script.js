let currentQuestion = 0;
let timeLeft = 30;
let totalScore = 0;
let totalTime = 0;
let timer;
const totalQuestions = document.querySelectorAll('.question').length;

function startQuiz() {
    showQuestion(currentQuestion);
    startTimer();
}

function startTimer() {
    document.getElementById("time-left").textContent = timeLeft;
    timer = setInterval(() => {
        timeLeft--;
        document.getElementById("time-left").textContent = timeLeft;
        if (timeLeft <= 0) {
            clearInterval(timer);
            nextQuestion(); // Jika waktu habis, pindah ke soal berikutnya
        }
    }, 1000);
}

function showQuestion(index) {
    document.getElementById(`question_${index}`).style.display = 'block';
    if (index > 0) {
        document.getElementById(`question_${index - 1}`).style.display = 'none';
    }
    document.getElementById("current-question").textContent = index + 1;
}

function checkAnswer(correctAnswer, userAnswer) {
    // Cek apakah jawaban benar dan tambahkan skor jika benar
    if (userAnswer === correctAnswer) {
        totalScore += 100; // Tambah 100 poin untuk jawaban benar
        playCorrectSound();
    } else {
        playWrongSound();
    }
    nextQuestion(); // Pindah ke soal berikutnya setelah menjawab
}

function nextQuestion() {
    clearInterval(timer); // Hentikan timer untuk soal saat ini
    totalTime += (30 - timeLeft); // Tambahkan waktu yang dihabiskan

    if (currentQuestion < totalQuestions - 1) {
        currentQuestion++;
        timeLeft = 30; // Reset timer untuk soal berikutnya
        showQuestion(currentQuestion);
        startTimer();
    } else {
        showResults();
    }
}

function showResults() {
    clearInterval(timer);
    totalTime += (30 - timeLeft); // Tambahkan waktu yang tersisa ke total waktu
    document.getElementById("total_score").value = totalScore; // Masukkan skor akhir ke input hidden
    document.getElementById("quizForm").submit(); // Kirim hasil ke leaderboard
}

function playCorrectSound() {
    const correctSound = new Audio('sounds/correctanswer.mp3');
    correctSound.play();
}

function playWrongSound() {
    const wrongSound = new Audio('sounds/wronganswer.mp3');
    wrongSound.play();
}
