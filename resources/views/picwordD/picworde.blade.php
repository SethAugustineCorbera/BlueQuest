<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>4 Pics 1 Word - Easy Level</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #0077b6;
            color: white;
            text-align: center;
            margin: 0;
            padding: 20px;
            transition: background 0.3s ease, color 0.3s ease;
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

        h1 {
            margin-bottom: 10px;
        }

        #puzzleContainer {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            color: black;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(2, 170px);
            gap: 10px;
            /* controls closeness */
            justify-content: center;
            /* centers inside the container */
        }

        .image-grid img {
            width: 170px;
            height: 170px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #0077b6;
        }

        .image-grid img:hover {
            transform: scale(1.05);
        }

        .letter-box {
            display: inline-block;
            width: 40px;
            height: 50px;
            border-bottom: 3px solid #0077b6;
            margin: 5px;
            font-size: 1.5rem;
            text-transform: uppercase;
            text-align: center;
            line-height: 50px;
            background: #f1f1f1;
            border-radius: 8px;
            margin-top: 10px;
        }

        .filled {
            background: #90e0ef;
            color: #023e8a;
            border-bottom: 3px solid #023e8a;
        }

        input {
            padding: 10px;
            width: 60%;
            border-radius: 10px;
            border: none;
            margin-top: 15px;
            font-size: 1rem;
            text-align: center;
        }

        button {
            background: #0077b6;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            margin: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #023e8a;
        }

        .feedback {
            margin-top: 15px;
            font-size: 1.1rem;
            display: none;
        }

        .correct {
            color: green;
        }

        .incorrect {
            color: red;
        }

        .stats {
            margin-top: 15px;
            font-weight: bold;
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

        #not {
            display: none;
        }

        /* Game over modal styles */
        .modal-overlay {
            position: fixed;
            inset: 0;
            display: none;
            /* toggled with inline style/display or via JS */
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.55);
            z-index: 2000;
            padding: 20px;
        }

        .modal-box {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            color: #0b1220;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 12px 40px rgba(2, 35, 76, 0.3);
            text-align: center;
        }
        .modal-box1 {
            width: 100%;
            max-width: 420px;
            background: transparent;
            color: #0055ff;
            padding: 24px;
            text-align: center;
        }

        .modal-box h2 {
            margin: 0 0 8px 0;
            font-size: 20px;
        }

        .modal-box p {
            margin: 6px 0 18px 0;
            font-size: 16px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .modal-actions .btn {
            padding: 10px 14px;
            border-radius: 8px;
            min-width: 110px;
        }


        @media (max-width: 999px) {

            #not {
                display: block;
                text-align: center;
            }

            #puzzleContainer {
                display: none;
            }

            #pic {
                margin-top: 50%;
            }

        }
    </style>
</head>

<body>
    <a href="{{ url('picword') }}" class="back-btn">✖</a>
    <h1 id="pic"> 4 Pics 1 Word - Easy Level</h1>

    <div id="puzzleContainer" style="display:none;">
        <div id="imageGrid" class="image-grid"></div>
        <div id="wordDisplay"></div>
        <input type="text" id="guessInput" placeholder="Type your answer..." />
        <br>
        <button onclick="submitGuess()">Submit</button>
        <button onclick="useHint()" id="hintBtn">Hint (3)</button>
        <button onclick="skipPuzzle()" id="skipBtn">Skip</button>
        <div id="feedback" class="feedback"></div>
        <div class="stats">
            <p>Score: <span id="score">0</span> | Level: <span id="level">1</span> / <span id="total"></span></p>
        </div>
    </div>
    <div id="not">
        <h1>Your device is not applicable </h1>
    </div>
    <!-- Game Over / Completion Modal -->
    <div id="gameOverModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <h2 id="modalTitle">Game Over</h2>
            <p id="modalMessage">Your final score: <strong id="modalScore">0</strong></p>
            <div class="modal-actions">
                <button id="playAgainBtn" class="btn">Play Again</button>
                <a href="{{ url('picword') }}"><button id="closeModalBtn" class="btn">Close</button></a>
            </div>
        </div>
    </div>
    <!-- Countdown overlay -->
    <div id="countdownOverlay" style="display:none;" class="modal-overlay countdown-overlay">
        <div class="modal-box1">
            <div id="countdownNumber" style="font-size:72px; font-weight:900;">3</div>
        </div>
    </div>
    <script>
        //  EASY LEVEL
        const puzzles = @json($puzzles);

        let currentPuzzle = 0;
        let score = 0;
        let hintsLeft = 3;
        let skipsLeft = 5;

        document.getElementById("total").textContent = puzzles.length;

        function loadPuzzle() {
            const puzzle = puzzles[currentPuzzle];
            const grid = document.getElementById("imageGrid");
            grid.innerHTML = puzzle.images
                .map(img => `<img src="${img}" alt="Puzzle Image">`)
                .join("");

            const display = document.getElementById("wordDisplay");
            display.innerHTML = "";
            for (let i = 0; i < puzzle.word.length; i++) {
                const box = document.createElement("div");
                box.className = "letter-box";
                box.id = "letter-" + i;
                display.appendChild(box);
            }

            document.getElementById("guessInput").value = "";
            document.getElementById("feedback").style.display = "none";
            updateButtons();
        }

        function submitGuess() {
            const guess = document.getElementById("guessInput").value.toUpperCase().trim();
            const correct = puzzles[currentPuzzle].word;

            if (guess === correct) {
                score += 1;
                showFeedback("✅ Correct! +1 point!", "correct");
                revealWord(correct);
                nextPuzzle();
            } else {
                showFeedback("❌ Try again!", "incorrect");
            }

            document.getElementById("score").textContent = score;
        }

        function revealWord(word) {
            for (let i = 0; i < word.length; i++) {
                const box = document.getElementById("letter-" + i);
                box.textContent = word[i];
                box.classList.add("filled");
            }
        }

        function useHint() {
            if (hintsLeft > 0) {
                const hint = puzzles[currentPuzzle].hints[3 - hintsLeft];
                showFeedback("Hint: " + hint, "correct");
                hintsLeft--;
                updateButtons();
            }
        }

        function skipPuzzle() {
            if (skipsLeft > 0) {
                skipsLeft--;
                showFeedback("Puzzle skipped!", "incorrect");
                nextPuzzle();
                updateButtons();
            }
        }

        function nextPuzzle() {
            setTimeout(() => {
                currentPuzzle++;
                if (currentPuzzle >= puzzles.length) {
                    gameOver();
                } else {
                    document.getElementById("level").textContent = currentPuzzle + 1;
                    loadPuzzle();
                }
            }, 1000);
        }

        function gameOver() {
            showFeedback(`Game Over! Final Score: ${score}`, "correct");

            // Send final score to server
            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                fetch('/save-picword-score', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ score: score, game_id: 3 })
                }).then(r => r.json()).then(data => console.log('picword score saved', data)).catch(err => console.error('picword save error', err));
            } catch (e) {
                console.error('Failed to send picword score', e);
            }

            // show modal with final score
            showGameOverModal(score);
        }

        // Modal helpers
        function showGameOverModal(finalScore) {
            const modal = document.getElementById('gameOverModal');
            const scoreEl = document.getElementById('modalScore');
            scoreEl.textContent = finalScore;
            modal.style.display = 'flex';
            // focus for accessibility
            document.getElementById('playAgainBtn').focus();
        }

        function closeGameOverModal() {
            const modal = document.getElementById('gameOverModal');
            modal.style.display = 'none';
        }

        // Play again resets the game
        document.addEventListener('click', function (e) {
            if (e.target && e.target.id === 'playAgainBtn') {
                // reset game state
                currentPuzzle = 0;
                score = 0;
                hintsLeft = 3;
                skipsLeft = 5;
                document.getElementById('score').textContent = score;
                document.getElementById('level').textContent = 1;
                updateButtons();
                // start after a countdown
                showCountdown(3, loadPuzzle);
                closeGameOverModal();
            }

        });

        // allow ESC to close modal
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('gameOverModal');
                if (modal && modal.style.display === 'flex') {
                    closeGameOverModal();
                }
            }
        });

        // Countdown helper
        function showCountdown(seconds, callback) {
            const overlay = document.getElementById('countdownOverlay');
            const num = document.getElementById('countdownNumber');
            const container = document.getElementById('puzzleContainer');
            if (container) container.style.display = 'none';
            overlay.style.display = 'flex';
            let n = seconds;
            num.textContent = n;
            const tick = setInterval(() => {
                n = n - 1;
                if (n > 0) {
                    num.textContent = n;
                } else {
                    clearInterval(tick);
                    num.textContent = 'Go!';
                    setTimeout(() => {
                        overlay.style.display = 'none';
                        if (container) container.style.display = '';
                        if (typeof callback === 'function') callback();
                    }, 650);
                }
            }, 1000);
        }

        function showFeedback(msg, type) {
            const feedback = document.getElementById("feedback");
            feedback.textContent = msg;
            feedback.className = "feedback " + type;
            feedback.style.display = "block";
        }

        function updateButtons() {
            document.getElementById("hintBtn").textContent = `Hint (${hintsLeft})`;
            document.getElementById("skipBtn").textContent = `Skip (${skipsLeft})`;
        }

        document.getElementById("guessInput").addEventListener("keypress", e => {
            if (e.key === "Enter") submitGuess();
        });

        // start with a short countdown then show the game
        showCountdown(3, loadPuzzle);
    </script>

</body>

</html>