<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>4 Pics 1 Word - Hard Level</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(to bottom right, #0077b6, #00b4d8);
            color: white;
            text-align: center;
            margin: 0;
            padding: 20px;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .image-grid img {
            width: 100%;
            border-radius: 10px;
            border: 2px solid #0077b6;
            transition: transform 0.3s;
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
    </style>
</head>

<body>

    <h1>4 Pics 1 Word - Hard Level</h1>

    <div id="puzzleContainer">
        <div id="imageGrid" class="image-grid"></div>
        <div id="wordDisplay"></div>
        <input type="text" id="guessInput" placeholder="Type your answer..." />
        <br>
        <button onclick="submitGuess()">Submit</button>
        <button onclick="useHint()" id="hintBtn">Hint (1)</button>
        <button onclick="skipPuzzle()" id="skipBtn">Skip</button>
        <div id="feedback" class="feedback"></div>
        <div class="stats">
            <p>Score: <span id="score">0</span> | Level: <span id="level">1</span> / <span id="total"></span></p>
        </div>
    </div>

    <script>
        // HARD LEVEL
        const puzzles = [
            {
                images: ["images/hard/overfishing1.jpg", "images/hard/overfishing2.jpg", "images/hard/overfishing3.jpg", "images/hard/overfishing4.jpg"],
                word: "OVERFISHING",
                hints: ["Too many fish caught", "Harms marine balance", "A threat to sustainability"]
            },
            {
                images: ["images/hard/coral1.jpg", "images/hard/coral2.jpg", "images/hard/coral3.jpg", "images/hard/coral4.jpg"],
                word: "CORALREEF",
                hints: ["Underwater ecosystem", "Home of many fish", "Affected by bleaching"]
            },
            {
                images: ["images/hard/pollution1.jpg", "images/hard/pollution2.jpg", "images/hard/pollution3.jpg", "images/hard/pollution4.jpg"],
                word: "POLLUTION",
                hints: ["Caused by waste", "Kills marine life", "Needs global cleanup"]
            },
            {
                images: ["images/hard/aquaculture1.jpg", "images/hard/aquaculture2.jpg", "images/hard/aquaculture3.jpg", "images/hard/aquaculture4.jpg"],
                word: "AQUACULTURE",
                hints: ["Fish farming", "Human-managed water system", "Alternative to overfishing"]
            },
            {
                images: ["images/hard/conservation1.jpg", "images/hard/conservation2.jpg", "images/hard/conservation3.jpg", "images/hard/conservation4.jpg"],
                word: "CONSERVATION",
                hints: ["Protecting oceans", "Saving sea life", "Goal of SDG 14"]
            }
        ];

        let currentPuzzle = 0;
        let score = 0;
        let hintsLeft = 1;
        let skipsLeft = 5;

        document.getElementById("total").textContent = puzzles.length;

        function loadPuzzle() {
            const puzzle = puzzles[currentPuzzle];
            const grid = document.getElementById("imageGrid");
            grid.innerHTML = puzzle.images.map(img => `<img src="${img}" alt="Puzzle Image">`).join("");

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
                score += 100;
                showFeedback("✅ Correct! +100 points!", "correct");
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
                const hint = puzzles[currentPuzzle].hints[1 - hintsLeft];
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

        loadPuzzle();
    </script>

</body>

</html>