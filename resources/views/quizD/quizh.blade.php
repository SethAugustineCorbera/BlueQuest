<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water Quiz</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            transition: background 0.3s ease, color 0.3s ease;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url('/images/climate.png') no-repeat center/cover;
            filter: blur(6px);
            transform: scale(1.1);
            z-index: -1;
            transition: filter 0.3s ease;
        }

        /* Floating Theme Toggle Button */
        #theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 12px 16px;
            border-radius: 50%;
            cursor: pointer;
            color: white;
            font-size: 24px;
            z-index: 1000;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #theme-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .quiz-card {
            width: 420px;
            height: 640px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.4);
        }

        .progress-bar {
            height: 10px;
            background: #4b0082;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(to right, #22c55e, #3b82f6);
            transition: width 0.5s ease-in-out;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            color: white;
            background: rgba(0, 0, 0, 0.4);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .show {
            opacity: 1;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            z-index: 50;
            transition: transform 0.2s, color 0.3s;
        }

        .back-btn:hover {
            color: #ef4444;
            transform: scale(1.2);
        }

        #countdownOverlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            font-weight: bold;
            color: white;
            z-index: 100;
        }

        .count-animate {
            animation: pop 1s ease forwards;
        }

        @keyframes pop {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.3);
                opacity: 1;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: bold;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
            color: white;
        }

        .action-btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">
    <a href="{{ url('quiz') }}" class="back-btn">✖</a>
    <div id="countdownOverlay">3</div>
    <div class="quiz-card bg-gray-800 text-white relative hidden" id="quizCard">
        <div class="progress-bar">
            <div id="progressFill" class="progress-fill"></div>
        </div>
        <div class="relative">
            <img id="questionImage" src="" alt="Question Image" class="w-full h-64 object-cover">
            <div id="feedbackOverlay" class="overlay"></div>
        </div>
        <div id="questionText"
            class="p-6 text-center text-xl font-semibold bg-gradient-to-r from-indigo-600 to-blue-500">
            Question here</div>
        <div class="p-6 flex flex-col items-center gap-4">
            <input id="answerInput" type="text" placeholder="Type your answer..."
                class="w-full p-3 rounded-lg text-black border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <div id="actionButtons" class="grid grid-cols-2 gap-3 w-full">
                <div id="submitBtn" class="action-btn bg-green-500">Submit</div>
                <div id="skipBtn" class="action-btn bg-red-500">Skip</div>
            </div>
        </div>
    </div>
    <script>
        window.onload = () => {
            const questions = @json($questions);
            let currentQuestion = 0;
            let score = 0;
            const questionText = document.getElementById("questionText");
            const questionImage = document.getElementById("questionImage");
            const feedbackOverlay = document.getElementById("feedbackOverlay");
            const progressFill = document.getElementById("progressFill");
            const quizCard = document.getElementById("quizCard");
            const answerInput = document.getElementById("answerInput");
            const submitBtn = document.getElementById("submitBtn");
            const skipBtn = document.getElementById("skipBtn");
            let timerInterval;
            let timeLeft = 30;
            const timerDisplay = document.createElement('div');
            timerDisplay.style.fontSize = '1.5rem';
            timerDisplay.style.fontWeight = 'bold';
            timerDisplay.style.margin = '10px 0';
            timerDisplay.style.color = '#fbbf24';
            timerDisplay.id = 'timerDisplay';
            function loadQuestion() {
                clearInterval(timerInterval);
                timeLeft = 30;
                if (!document.getElementById('timerDisplay')) {
                    quizCard.insertBefore(timerDisplay, quizCard.children[2]);
                }
                timerDisplay.textContent = `⏰ Time Left: ${timeLeft}s`;
                timerInterval = setInterval(() => {
                    timeLeft--;
                    timerDisplay.textContent = `⏰ Time Left: ${timeLeft}s`;
                    if (timeLeft <= 0) {
                        clearInterval(timerInterval);
                        checkAnswer(true, true); // auto-skip
                    }
                }, 1000);
                const q = questions[currentQuestion];
                questionText.textContent = q.question;
                questionImage.src = q.image;
                answerInput.value = "";
                progressFill.style.width = `${(currentQuestion / questions.length) * 100}%`;
            }
            function checkAnswer(skip = false, auto = false) {
                clearInterval(timerInterval);
                const q = questions[currentQuestion];
                const userAnswer = answerInput.value.trim();
                const correctAnswer = q.answer;
                if (skip) {
                    feedbackOverlay.textContent = auto ? `⏰ Time's up! Correct answer: ${q.answer}` : `⏭️ Skipped! Correct answer: ${q.answer}`;
                    feedbackOverlay.classList.add("show");
                    setTimeout(() => {
                        feedbackOverlay.classList.remove("show");
                        currentQuestion++;
                        if (currentQuestion < questions.length) {
                            loadQuestion();
                        } else {
                            showResult();
                        }
                    }, 1500);
                    return;
                }
                if (!userAnswer) {
                    feedbackOverlay.textContent = "Please enter an answer.";
                    feedbackOverlay.classList.add("show");
                    setTimeout(() => feedbackOverlay.classList.remove("show"), 1200);
                    return;
                }
                if (userAnswer.trim().toLowerCase() === correctAnswer.toLowerCase()) {
                    feedbackOverlay.textContent = "✅ Correct!";
                    feedbackOverlay.classList.add("show");
                    score += 5;
                    setTimeout(() => {
                        feedbackOverlay.classList.remove("show");
                        currentQuestion++;
                        if (currentQuestion < questions.length) {
                            loadQuestion();
                        } else {
                            showResult();
                        }
                    }, 1500);
                } else {
                    feedbackOverlay.textContent = "❌ Incorrect! Try again.";
                    feedbackOverlay.classList.add("show");
                    setTimeout(() => feedbackOverlay.classList.remove("show"), 1200);
                }
            }
            submitBtn.onclick = () => checkAnswer(false);
            skipBtn.onclick = () => checkAnswer(true);
            function showResult() {
                // Send score and game name to backend
                fetch('/save-score', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ score: score, game_id: 1 })
                })
                    .then(async response => {
                        if (response.status === 403) {
                            quizCard.innerHTML = `<div class='h-full flex flex-col items-center justify-center p-8 text-center'><h2 class='text-3xl font-bold mb-6'>Already Played</h2><p class='text-lg mb-4'>You have already played this quiz. Only your first score counts for the leaderboard.</p><a href="{{ url('quiz') }}" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold">Back to Quiz</a></div>`;
                            return;
                        }
                        if (response.status === 401) {
                            quizCard.innerHTML = `<div class='h-full flex flex-col items-center justify-center p-8 text-center'><h2 class='text-2xl font-bold mb-4'>Please log in</h2><p class='mb-4'>You need to be logged in for your score to be saved.</p><a href="/login" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold">Login</a></div>`;
                            return;
                        }
                        if (!response.ok) console.error('Save score failed', response.status);
                        quizCard.innerHTML = `
                        <div class="h-full flex flex-col items-center justify-center p-8 text-center">
                            <h2 class="text-3xl font-bold mb-6">🎉 Congratulations!</h2>
                            <p class="text-lg mb-4">You finished the quiz on <span class="font-semibold"><br>Climate Change Hard</span>.</p>
                            <p class="text-2xl font-bold mb-6">Your Score: ${score} / 25</p>
                            <a href="{{ url('quiz') }}" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold">Back to Quiz</a>
                        </div>
                    `;
                    })
                    .catch(err => {
                        console.error('Network error saving score', err);
                        quizCard.innerHTML = `
                        <div class="h-full flex flex-col items-center justify-center p-8 text-center">
                            <h2 class="text-3xl font-bold mb-6">🎉 Congratulations!</h2>
                            <p class="text-lg mb-4">You finished the quiz on <span class="font-semibold"><br>Climate Change Hard</span>.</p>
                            <p class="text-2xl font-bold mb-6">Your Score: ${score} / 25</p>
                            <a href="{{ url('quiz') }}" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold">Back to Quiz</a>
                        </div>
                    `;
                    });
            }
            // Countdown
            const countdownOverlay = document.getElementById("countdownOverlay");
            let countdown = 3;
            function runCountdown() {
                countdownOverlay.textContent = countdown > 0 ? countdown : "Go!";
                countdownOverlay.classList.add("count-animate");
                setTimeout(() => {
                    countdownOverlay.classList.remove("count-animate");
                    if (countdown > 0) {
                        countdown--;
                        runCountdown();
                    } else {
                        setTimeout(() => {
                            countdownOverlay.style.display = "none";
                            quizCard.classList.remove("hidden");
                            loadQuestion();
                        }, 600);
                    }
                }, 1000);
            }
            runCountdown();
        };
    </script>
</body>

</html>