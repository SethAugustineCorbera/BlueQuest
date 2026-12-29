<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>4 Pics 1 Word - Medium Level</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(to bottom right, #0096c7, #00b4d8);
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
            border: 2px solid #0096c7;
            transition: transform 0.3s;
        }

        .image-grid img:hover {
            transform: scale(1.05);
        }

        .letter-box {
            display: inline-block;
            width: 40px;
            height: 50px;
            border-bottom: 3px solid #0096c7;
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
            background: #0096c7;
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

    <h1>4 Pics 1 Word - Medium Level</h1>

    <div id="puzzleContainer">
        <div id="imageGrid" class="image-grid"></div>
        <div id="wordDisplay"></div>
        <input type="text" id="guessInput" placeholder="Type your answer..." />
        <br>
        <button onclick="submitGuess()">Submit</button>
        <button onclick="useHint()" id="hintBtn">Hint (2)</button>
        <button onclick="skipPuzzle()" id="skipBtn">Skip</button>
        <div id="feedback" class="feedback"></div>
        <div class="stats">
            <p>Score: <span id="score">0</span> | Level: <span id="level">1</span> / <span id="total"></span></p>
        </div>
    </div>

    <script>
        // 🟡 MEDIUM LEVEL
        const puzzles = [
            {
                images: ["images/coral1.jpg", "images/coral2.jpg", "images/coral3.jpg", "images/coral4.jpg"],
                word: "CORAL",
                hints: ["Colorful marine habitat", "Home to many fish", "Threatened by bleaching"]
            },
            {
                images: ["images/ocean1.jpg", "images/ocean2.jpg", "images/ocean3.jpg", "images/ocean4.jpg"],
                word: "OCEAN",
                hints: ["Covers most of the Earth", "Whales live here", "Very deep and vast"]
            },
            {
                images: ["images/plastic1.jpg", "images/plastic2.jpg", "images/plastic3.jpg", "images/plastic4.jpg"],
                word: "PLASTIC",
                hints: ["Pollutes the sea", "Non-biodegradable waste", "Harmful to sea turtles"]
            },
            {
                images: ["images/turtle1.jpg", "images/turtle2.jpg", "images/turtle3.jpg", "images/turtle4.jpg"],
                word: "TURTLE",
                hints: ["Slow swimmer", "Lays eggs on the beach", "Endangered sea animal"]
            },
            {
                images: ["images/current1.jpg", "images/current2.jpg", "images/current3.jpg", "images/current4.jpg"],
                word: "CURRENT",
                hints: ["Moves underwater", "Affects ship direction", "Powerful ocean flow"]
            }
        ];

        let currentPuzzle = 0;
        let score = 0;
        let hintsLeft = 2;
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
                const hint = puzzles[currentPuzzle].hints[2 - hintsLeft];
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