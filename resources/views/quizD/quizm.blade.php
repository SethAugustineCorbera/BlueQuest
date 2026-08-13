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
            background: url('/images/pollution.png') no-repeat center/cover;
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

        .answer-btn {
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

        .answer-btn:hover {
            transform: scale(1.05);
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

        /* Countdown */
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
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">
    <a href="{{ url('quiz') }}" class="back-btn">✖</a>

    <!-- Countdown -->
    <div id="countdownOverlay">3</div>

    <!-- Quiz -->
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
        <div id="answersContainer" class="grid grid-cols-2 gap-3 p-6"></div>
    </div>
    <script>
        window.onload = () => {
            const questions = @json($questions);

            const colors = ["bg-red-500", "bg-blue-500", "bg-yellow-500", "bg-green-500"];
            let currentQuestion = 0;
            let score = 0;

            let questionText = document.getElementById("questionText");
            let questionImage = document.getElementById("questionImage");
            let answersContainer = document.getElementById("answersContainer");
            let feedbackOverlay = document.getElementById("feedbackOverlay");
            let progressFill = document.getElementById("progressFill");
            const quizCard = document.getElementById("quizCard");

            function loadQuestion() {
                const q = questions[currentQuestion];
                questionText.textContent = q.question;
                questionImage.src = q.image;
                answersContainer.innerHTML = "";

                q.answers.forEach((answer, i) => {
                    const btn = document.createElement("div");
                    btn.className = `answer-btn ${colors[i % colors.length]}`;
                    btn.textContent = answer;
                    btn.onclick = () => checkAnswer(i, btn);
                    answersContainer.appendChild(btn);
                });

                progressFill.style.width = `${(currentQuestion / questions.length) * 100}%`;
            }

            function checkAnswer(i, btn) {
                const q = questions[currentQuestion];
                const buttons = answersContainer.querySelectorAll(".answer-btn");

                if (i === q.correct) {
                    score += 3;
                    feedbackOverlay.textContent = "✅ Correct!";
                    feedbackOverlay.classList.add("show");
                    btn.style.background = "#22c55e";
                    buttons.forEach((b, index) => {
                        if (index !== i) b.style.background = "#6b7280";
                    });
                } else {
                    feedbackOverlay.textContent = "❌ Incorrect!";
                    feedbackOverlay.classList.add("show");
                    btn.style.background = "#ef4444";
                    buttons.forEach((b, index) => {
                        if (index === q.correct) b.style.background = "#22c55e";
                        else if (index !== i) b.style.background = "#6b7280";
                    });
                }

                setTimeout(() => {
                    feedbackOverlay.classList.remove("show");
                    currentQuestion++;
                    if (currentQuestion < questions.length) {
                        loadQuestion();
                    } else {
                        showResult();
                    }
                }, 1500);
            }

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
                        if (response.status === 401) {
                            quizCard.innerHTML = `<div class='h-full flex flex-col items-center justify-center p-8 text-center'><h2 class='text-2xl font-bold mb-4'>Please log in</h2><p class='mb-4'>You need to be logged in for your score to be saved.</p><a href="/login" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold">Login</a></div>`;
                            return;
                        }
                        if (response.status === 403) {
                            quizCard.innerHTML = `<div class='h-full flex flex-col items-center justify-center p-8 text-center'><h2 class='text-3xl font-bold mb-6'>Already Played</h2><p class='text-lg mb-4'>You have already played this quiz. Only your first score counts for the leaderboard.</p><a href="quiz" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold">Back to Quiz</a></div>`;
                            return;
                        }
                        if (!response.ok) console.error('Save score failed', response.status);
                        quizCard.innerHTML = `
            <div class="h-full flex flex-col items-center justify-center p-8 text-center">
              <h2 class="text-3xl font-bold mb-6">🎉 Congratulations!</h2>
              <p class="text-lg mb-4">You finished the quiz on <span class="font-semibold"><br>Marine Pollution Medium</span>.</p>
              <p class="text-2xl font-bold mb-6">Your Score: ${score} /15</p>
              <a href=\"quiz\" class=\"mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold\">Back to Quiz</a>
            </div>
          `;
                    })
                    .catch(err => {
                        console.error('Network error saving score', err);
                        quizCard.innerHTML = `
            <div class="h-full flex flex-col items-center justify-center p-8 text-center">
              <h2 class="text-3xl font-bold mb-6">🎉 Congratulations!</h2>
              <p class="text-lg mb-4">You finished the quiz on <span class="font-semibold"><br>Marine Pollution Medium</span>.</p>
              <p class="text-2xl font-bold mb-6">Your Score: ${score} /15</p>
              <a href=\"quiz\" class=\"mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold\">Back to Quiz</a>
            </div>
          `;
                    });
            }

            //  Countdown logic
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