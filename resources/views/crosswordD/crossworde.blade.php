<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Search Challenge</title>
    <style>
        body {
            box-sizing: border-box;
            margin: 0;
            padding: 20px;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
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

        .game-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
            align-items: start;
        }

        .game-header {
            grid-column: 1 / -1;
            text-align: center;
            margin-bottom: 20px;
        }

        .game-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .game-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 20px;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .grid-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .word-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 2px;
            margin: 0 auto;
            max-width: 600px;
        }

        .grid-cell {
            aspect-ratio: 1;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1rem;
            color: #495057;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .grid-cell:hover {
            background: #e3f2fd;
            transform: scale(1.05);
        }

        .grid-cell.selected {
            background: #4fc3f7;
            color: white;
            border-color: #29b6f6;
        }

        .grid-cell.found {
            background: #66bb6a;
            color: white;
            border-color: #4caf50;
            animation: foundPulse 0.6s ease;
        }

        @keyframes foundPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
            }
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .word-list-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .word-list-title {
            color: #495057;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }

        .word-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .word-item {
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 10px;
            color: #495057;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .word-item.found {
            background: #66bb6a;
            color: white;
            text-decoration: line-through;
            transform: scale(0.95);
            opacity: 0.7;
        }

        .controls {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .btn {
            padding: 15px 25px;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(238, 90, 36, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(45deg, #74b9ff, #0984e3);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(116, 185, 255, 0.4);
        }

        .instructions {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .game-complete {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .complete-modal {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            color: #495057;
            max-width: 400px;
            animation: modalPop 0.5s ease;
        }

        @keyframes modalPop {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .complete-title {
            font-size: 2rem;
            color: #66bb6a;
            margin-bottom: 20px;
        }

        .complete-stats {
            margin: 20px 0;
            font-size: 1.1rem;
        }

        /* Countdown overlay */
        .countdown-overlay {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1500;
            padding: 20px;
        }

        .countdown-box {
            background: transparent;
            padding: 30px 36px;
            border-radius: 12px;
            color: #495057;
            text-align: center;
            max-width: 380px;
        }

        .countdown-number {
            font-size: 72px;
            font-weight: 900;
        }

        #res {
            display: none;
        }

        @media (max-width: 1300px) {
            .game-container {
                display: none;
            }

            #res {
                display: block;
                justify-content: center;
                text-align: center;
                margin-top: 50%;
            }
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
    </style>
</head>

<body>
    <a href="{{ url('crossword') }}" class="back-btn">✖</a>

    <div class="game-container" style="display:none;">
        <div class="game-header">
            <h1 class="game-title">🔍 Crossword Challenge</h1>
            <div class="game-stats">
                <div class="stat-item">
                    <div class="stat-label">Time</div>
                    <div class="stat-value" id="timer">10:00</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Found</div>
                    <div class="stat-value" id="found-count">0/{{ count($words) }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Score</div>
                    <div class="stat-value" id="score">0</div>
                </div>
            </div>
        </div>

        <div class="grid-container">
            <div class="word-grid" id="word-grid"></div>
        </div>

        <div class="sidebar">
            <div class="word-list-container">
                <h3 class="word-list-title">Find These Words</h3>
                <div class="word-list" id="word-list"></div>
            </div>

            <div class="controls">
                <button class="btn btn-primary" onclick="requestReset()">🔄 Reset Game</button>
                <button class="btn btn-secondary" onclick="togglePause()">⏸️ Pause</button>
            </div>

            <div class="instructions">
                <strong>How to Play:</strong><br>
                • Click and drag to select words<br>
                • Words can be horizontal, vertical, or diagonal<br>
                • Find all words before time runs out<br>
                • Higher score for faster completion!
            </div>
        </div>
    </div>
    <!-- Countdown overlay (initial start / reset) -->
    <div id="countdownOverlay" class="countdown-overlay" style="display:none;">
        <div class="countdown-box">
            <div id="countdownNumber" class="countdown-number">3</div>
        </div>
    </div>

    <div class="game-complete" id="game-complete">
        <div class="complete-modal">
            <h2 class="complete-title">🎉 Congratulations!</h2>
            <div class="complete-stats" id="final-stats"></div>
            <button class="btn btn-primary" onclick="window.location.href='/crossword'">Go to Crossword</button>
        </div>
    </div>
    <div id="res">
        <h1>Crossword Challenge</h1>
        <h1>Your device is not applicable.</h1>
    </div>
    <script>
        const WORDS = @json($words);
        const GRID_SIZE = {{ $gridSize }};

        let grid = [];
        let placedWords = [];
        let foundWords = new Set();
        let isSelecting = false;
        let selectedCells = [];
        let startTime = Date.now();
        let gameTime = {{ $timeLimit ?? 600 }}; // Time limit in seconds
        let timerInterval;
        let isPaused = false;
        let score = 0;

        // Audio context for sound effects
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();

        function playSound(frequency, duration, type = 'sine') {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.value = frequency;
            oscillator.type = type;

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + duration);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + duration);
        }

        function initializeGrid() {
            grid = Array(GRID_SIZE).fill().map(() => Array(GRID_SIZE).fill(''));
            placedWords = [];
            foundWords.clear();

            // Place words in grid
            WORDS.forEach(word => placeWord(word));

            // Fill empty cells with random letters
            for (let i = 0; i < GRID_SIZE; i++) {
                for (let j = 0; j < GRID_SIZE; j++) {
                    if (grid[i][j] === '') {
                        grid[i][j] = String.fromCharCode(65 + Math.floor(Math.random() * 26));
                    }
                }
            }
        }

        function placeWord(word) {
            const directions = [
                [0, 1],   // horizontal
                [1, 0],   // vertical
                [1, 1],   // diagonal down-right
                [-1, 1],  // diagonal up-right
                [0, -1],  // horizontal backwards
                [-1, 0],  // vertical backwards
                [-1, -1], // diagonal up-left
                [1, -1]   // diagonal down-left
            ];

            let placed = false;
            let attempts = 0;

            while (!placed && attempts < 100) {
                const direction = directions[Math.floor(Math.random() * directions.length)];
                const startRow = Math.floor(Math.random() * GRID_SIZE);
                const startCol = Math.floor(Math.random() * GRID_SIZE);

                if (canPlaceWord(word, startRow, startCol, direction)) {
                    for (let i = 0; i < word.length; i++) {
                        const row = startRow + i * direction[0];
                        const col = startCol + i * direction[1];
                        grid[row][col] = word[i];
                    }

                    placedWords.push({
                        word: word,
                        start: [startRow, startCol],
                        direction: direction,
                        cells: Array.from({ length: word.length }, (_, i) => [
                            startRow + i * direction[0],
                            startCol + i * direction[1]
                        ])
                    });
                    placed = true;
                }
                attempts++;
            }
        }

        function canPlaceWord(word, startRow, startCol, direction) {
            for (let i = 0; i < word.length; i++) {
                const row = startRow + i * direction[0];
                const col = startCol + i * direction[1];

                if (row < 0 || row >= GRID_SIZE || col < 0 || col >= GRID_SIZE) {
                    return false;
                }

                if (grid[row][col] !== '' && grid[row][col] !== word[i]) {
                    return false;
                }
            }
            return true;
        }

        function renderGrid() {
            const gridElement = document.getElementById('word-grid');
            gridElement.innerHTML = '';

            for (let i = 0; i < GRID_SIZE; i++) {
                for (let j = 0; j < GRID_SIZE; j++) {
                    const cell = document.createElement('div');
                    cell.className = 'grid-cell';
                    cell.textContent = grid[i][j];
                    cell.dataset.row = i;
                    cell.dataset.col = j;

                    cell.addEventListener('mousedown', startSelection);
                    cell.addEventListener('mouseenter', continueSelection);
                    cell.addEventListener('mouseup', endSelection);

                    gridElement.appendChild(cell);
                }
            }
        }

        function renderWordList() {
            const wordListElement = document.getElementById('word-list');
            wordListElement.innerHTML = '';

            WORDS.forEach(word => {
                const wordElement = document.createElement('div');
                wordElement.className = 'word-item';
                wordElement.textContent = word;
                if (foundWords.has(word)) {
                    wordElement.classList.add('found');
                }
                wordListElement.appendChild(wordElement);
            });
        }

        function startSelection(e) {
            if (isPaused) return;
            isSelecting = true;
            selectedCells = [];
            clearSelection();

            const row = parseInt(e.target.dataset.row);
            const col = parseInt(e.target.dataset.col);
            selectedCells.push([row, col]);
            e.target.classList.add('selected');
        }

        function continueSelection(e) {
            if (!isSelecting || isPaused) return;

            const row = parseInt(e.target.dataset.row);
            const col = parseInt(e.target.dataset.col);

            if (selectedCells.length > 0) {
                const [startRow, startCol] = selectedCells[0];
                const cells = getLineCells(startRow, startCol, row, col);

                clearSelection();
                cells.forEach(([r, c]) => {
                    const cell = document.querySelector(`[data-row="${r}"][data-col="${c}"]`);
                    if (cell) {
                        cell.classList.add('selected');
                    }
                });
                selectedCells = cells;
            }
        }

        function endSelection() {
            if (!isSelecting || isPaused) return;
            isSelecting = false;

            const selectedWord = selectedCells.map(([row, col]) => grid[row][col]).join('');
            const reversedWord = selectedWord.split('').reverse().join('');

            let foundWord = null;
            if (WORDS.includes(selectedWord) && !foundWords.has(selectedWord)) {
                foundWord = selectedWord;
            } else if (WORDS.includes(reversedWord) && !foundWords.has(reversedWord)) {
                foundWord = reversedWord;
            }

            if (foundWord) {
                foundWords.add(foundWord);
                selectedCells.forEach(([row, col]) => {
                    const cell = document.querySelector(`[data-row="${row}"][data-col="${col}"]`);
                    cell.classList.remove('selected');
                    cell.classList.add('found');
                });

                playSound(523, 0.3); // C note for success
                updateScore();
                renderWordList();

                if (foundWords.size === WORDS.length) {
                    endGame(true);
                }
            } else {
                clearSelection();
                playSound(200, 0.2, 'sawtooth'); // Lower sound for incorrect
            }
        }

        function getLineCells(startRow, startCol, endRow, endCol) {
            const cells = [];
            const deltaRow = endRow - startRow;
            const deltaCol = endCol - startCol;

            if (deltaRow === 0 && deltaCol === 0) {
                return [[startRow, startCol]];
            }

            const steps = Math.max(Math.abs(deltaRow), Math.abs(deltaCol));
            const stepRow = deltaRow === 0 ? 0 : deltaRow / Math.abs(deltaRow);
            const stepCol = deltaCol === 0 ? 0 : deltaCol / Math.abs(deltaCol);

            // Check if it's a valid line (horizontal, vertical, or diagonal)
            if (Math.abs(deltaRow) !== Math.abs(deltaCol) && deltaRow !== 0 && deltaCol !== 0) {
                return [[startRow, startCol]];
            }

            for (let i = 0; i <= steps; i++) {
                const row = startRow + i * stepRow;
                const col = startCol + i * stepCol;
                if (row >= 0 && row < GRID_SIZE && col >= 0 && col < GRID_SIZE) {
                    cells.push([row, col]);
                }
            }

            return cells;
        }

        function clearSelection() {
            document.querySelectorAll('.grid-cell.selected').forEach(cell => {
                cell.classList.remove('selected');
            });
        }

        function updateScore() {
            score = foundWords.size * 1;

            document.getElementById('score').textContent = score;
            document.getElementById('found-count').textContent = `${foundWords.size}/${WORDS.length}`;
        }

        function startTimer() {
            timerInterval = setInterval(() => {
                if (!isPaused) {
                    gameTime--;
                    const minutes = Math.floor(gameTime / 60);
                    const seconds = gameTime % 60;
                    document.getElementById('timer').textContent =
                        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                    if (gameTime <= 0) {
                        endGame(false);
                    }
                }
            }, 1000);
        }

        function endGame(won) {
            clearInterval(timerInterval);

            const modal = document.getElementById('game-complete');
            const stats = document.getElementById('final-stats');

            if (won) {
                stats.innerHTML = `
                    <div>🎉 You found all words!</div>
                    <div>Time: ${Math.floor((600 - gameTime) / 60)}:${((600 - gameTime) % 60).toString().padStart(2, '0')}</div>
                    <div>Final Score: ${score}</div>
                `;
                playSound(659, 0.5); // E note for victory
            } else {
                stats.innerHTML = `
                    <div>⏰ Time's up!</div>
                    <div>Words Found: ${foundWords.size}/${WORDS.length}</div>
                    <div>Final Score: ${score}</div>
                `;
            }

            modal.style.display = 'flex';

            // Send final score to server (consolidated per-user)
            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                fetch('/save-crossword-score', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ score: score, game_id: 3 })
                }).then(r => r.json()).then(data => {
                    console.log('crossword score saved', data);
                }).catch(err => console.error('crossword save error', err));
            } catch (e) {
                console.error('Failed to send crossword score', e);
            }
        }

        function resetGame() {
            clearInterval(timerInterval);
            gameTime = {{ $timeLimit ?? 600 }};
            score = 0;
            isPaused = false;

            document.getElementById('game-complete').style.display = 'none';
            const minutes = Math.floor(gameTime / 60);
            const seconds = gameTime % 60;
            document.getElementById('timer').textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            document.getElementById('found-count').textContent = `0/${WORDS.length}`;
            document.getElementById('score').textContent = '0';

            initializeGrid();
            renderGrid();
            renderWordList();
            startTimer();
        }

        function togglePause() {
            isPaused = !isPaused;
            const btn = event.target;
            btn.textContent = isPaused ? '▶️ Resume' : '⏸️ Pause';
        }

        // Initialize game using a short countdown
        function requestReset() {
            showCountdown(3, resetGame);
        }

        function showCountdown(seconds, callback) {
            const overlay = document.getElementById('countdownOverlay');
            const num = document.getElementById('countdownNumber');
            const container = document.querySelector('.game-container');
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
                    }, 600);
                }
            }, 1000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            showCountdown(3, resetGame);
        });

        // Prevent context menu on grid
        document.getElementById('word-grid').addEventListener('contextmenu', e => e.preventDefault());


    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'98dc8baf703afdc5',t:'MTc2MDMzNDQ4Mi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>