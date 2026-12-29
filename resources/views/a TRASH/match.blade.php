<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marine Match - Memory Card Game</title>
    <script src="/_sdk/element_sdk.js"></script>
    <style>
        body {
            box-sizing: border-box;
            margin: 0;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
            min-height: 100%;
            color: white;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Dark Mode Styles */
        body.dark-mode {
            background: linear-gradient(135deg, #0d1117 0%, #161b22 50%, #1e1e1e 100%);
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

        html,
        body {
            height: 100%;
        }

        .game-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .game-header {
            margin-bottom: 30px;
        }

        .game-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .instructions {
            font-size: 1.1rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .game-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 20px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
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

        .game-board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .memory-card {
            aspect-ratio: 1;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            cursor: pointer;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s;
            border: 3px solid rgba(255, 255, 255, 0.5);
        }

        .memory-card:hover {
            transform: scale(1.05);
        }

        .memory-card.flipped {
            transform: rotateY(180deg);
        }

        .memory-card.matched {
            background: rgba(34, 197, 94, 0.8);
            border-color: #22c55e;
            cursor: default;
        }

        .card-face {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            box-sizing: border-box;
        }

        .card-back {
            background: linear-gradient(135deg, #0ea5e9, #06b6d4);
            color: white;
            font-size: 2rem;
        }

        .card-front {
            background: white;
            color: #1e40af;
            transform: rotateY(180deg);
            flex-direction: column;
            text-align: center;
        }

        .card-emoji {
            font-size: 2.5rem;
            margin-bottom: 5px;
        }

        .card-text {
            font-size: 0.8rem;
            font-weight: bold;
            line-height: 1.2;
        }

        .game-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: #22c55e;
            color: white;
        }

        .btn-primary:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .game-complete {
            background: rgba(34, 197, 94, 0.9);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
            border: 2px solid #22c55e;
        }

        .complete-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .complete-stats {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }



        .loading {
            opacity: 0.7;
        }

        @media (max-width: 600px) {
            .game-board {
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .game-stats {
                gap: 15px;
            }

            .stat-item {
                padding: 10px 15px;
            }

            .card-emoji {
                font-size: 2rem;
            }

            .card-text {
                font-size: 0.7rem;
            }
        }
    </style>
    <style>
        @view-transition {
            navigation: auto;
        }
    </style>
    <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
    <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
</head>

<body>
    <button id="theme-toggle" title="Toggle Dark Mode">🌙</button>
    <main class="game-container">
        <header class="game-header">
            <h1 class="game-title" id="gameTitle">Marine Match</h1>
            <p class="instructions" id="instructionsText">Match pairs of marine creatures to learn about ocean life!</p>
        </header>
        <div class="game-stats">
            <div class="stat-item">
                <div class="stat-label">
                    Time
                </div>
                <div class="stat-value" id="timeDisplay">
                    0:00
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-label">
                    Matches
                </div>
                <div class="stat-value" id="matchesDisplay">
                    0/8
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-label">
                    Score
                </div>
                <div class="stat-value" id="scoreDisplay">
                    0
                </div>
            </div>
        </div>
        <div class="game-controls"><button class="btn btn-primary" id="startBtn">Start Game</button> <button
                class="btn btn-secondary" id="resetBtn" disabled>Reset Game</button>
        </div>
        <div class="game-board" id="gameBoard"></div>
        <div class="game-complete" id="gameComplete" style="display: none;">
            <div class="complete-title">
                🎉 Congratulations!
            </div>
            <div class="complete-stats" id="completeStats"></div>
            <div><button class="btn btn-primary" id="playAgainBtn">Play Again</button>
            </div>
        </div>
    </main>
    <script>
        // Marine creatures data with emojis and facts
        const marineData = [
            { emoji: '🐙', name: 'Octopus', fact: 'Has 3 hearts & blue blood' },
            { emoji: '🦈', name: 'Shark', fact: 'Existed before dinosaurs' },
            { emoji: '🐢', name: 'Sea Turtle', fact: 'Can live over 100 years' },
            { emoji: '🐋', name: 'Whale', fact: 'Largest animal on Earth' },
            { emoji: '🦀', name: 'Crab', fact: 'Walks sideways on land' },
            { emoji: '🐠', name: 'Tropical Fish', fact: 'Can change colors' },
            { emoji: '🦑', name: 'Squid', fact: 'Has 10 arms with suckers' },
            { emoji: '🐡', name: 'Pufferfish', fact: 'Inflates when threatened' }
        ];

        // Game state
        let gameState = {
            cards: [],
            flippedCards: [],
            matchedPairs: 0,
            startTime: null,
            gameTimer: null,
            timeElapsed: 0,
            score: 0,
            gameActive: false,
            canFlip: true
        };

        // Current game data
        let currentGameData = [];

        // Default configuration
        const defaultConfig = {
            game_title: "Marine Match",
            instructions_text: "Match pairs of marine creatures to learn about ocean life!",
            start_button_text: "Start Game",
            primary_color: "#22c55e",
            secondary_color: "#06b6d4",
            background_color: "#1e3a8a",
            font_family: "Segoe UI",
            font_size: 16
        };

        // Initialize SDKs
        async function initializeApp() {
            // Initialize Element SDK
            if (window.elementSdk) {
                window.elementSdk.init({
                    defaultConfig,
                    render,
                    mapToCapabilities,
                    mapToEditPanelValues
                });
            }

            setupGame();
        }

        // Render function for Element SDK
        async function render(config) {
            const gameTitle = document.getElementById('gameTitle');
            const instructionsText = document.getElementById('instructionsText');
            const startBtn = document.getElementById('startBtn');

            if (gameTitle) {
                gameTitle.textContent = config.game_title || defaultConfig.game_title;
                gameTitle.style.fontFamily = `${config.font_family || defaultConfig.font_family}, Arial, sans-serif`;
                gameTitle.style.fontSize = `${(config.font_size || defaultConfig.font_size) * 2.5 / 16}rem`;
            }

            if (instructionsText) {
                instructionsText.textContent = config.instructions_text || defaultConfig.instructions_text;
                instructionsText.style.fontFamily = `${config.font_family || defaultConfig.font_family}, Arial, sans-serif`;
                instructionsText.style.fontSize = `${(config.font_size || defaultConfig.font_size) * 1.1 / 16}rem`;
            }

            if (startBtn) {
                startBtn.textContent = config.start_button_text || defaultConfig.start_button_text;
                startBtn.style.backgroundColor = config.primary_color || defaultConfig.primary_color;
                startBtn.style.fontFamily = `${config.font_family || defaultConfig.font_family}, Arial, sans-serif`;
            }

            // Update other elements with fonts
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach(item => {
                item.style.fontFamily = `${config.font_family || defaultConfig.font_family}, Arial, sans-serif`;
            });
        }

        // Capabilities mapping
        function mapToCapabilities(config) {
            return {
                recolorables: [
                    {
                        get: () => config.primary_color || defaultConfig.primary_color,
                        set: (value) => {
                            if (window.elementSdk) {
                                window.elementSdk.setConfig({ primary_color: value });
                            }
                        }
                    },
                    {
                        get: () => config.secondary_color || defaultConfig.secondary_color,
                        set: (value) => {
                            if (window.elementSdk) {
                                window.elementSdk.setConfig({ secondary_color: value });
                            }
                        }
                    }
                ],
                borderables: [],
                fontEditable: {
                    get: () => config.font_family || defaultConfig.font_family,
                    set: (value) => {
                        if (window.elementSdk) {
                            window.elementSdk.setConfig({ font_family: value });
                        }
                    }
                },
                fontSizeable: {
                    get: () => config.font_size || defaultConfig.font_size,
                    set: (value) => {
                        if (window.elementSdk) {
                            window.elementSdk.setConfig({ font_size: value });
                        }
                    }
                }
            };
        }

        // Edit panel values mapping
        function mapToEditPanelValues(config) {
            return new Map([
                ["game_title", config.game_title || defaultConfig.game_title],
                ["instructions_text", config.instructions_text || defaultConfig.instructions_text],
                ["start_button_text", config.start_button_text || defaultConfig.start_button_text]
            ]);
        }

        // Setup game
        function setupGame() {
            const startBtn = document.getElementById('startBtn');
            const resetBtn = document.getElementById('resetBtn');
            const playAgainBtn = document.getElementById('playAgainBtn');

            startBtn.addEventListener('click', startGame);
            resetBtn.addEventListener('click', resetGame);
            playAgainBtn.addEventListener('click', playAgain);

            resetGame();
        }

        // Start game
        function startGame() {
            gameState.gameActive = true;
            gameState.startTime = Date.now();
            gameState.timeElapsed = 0;
            gameState.score = 0;
            gameState.matchedPairs = 0;
            gameState.flippedCards = [];
            gameState.canFlip = true;

            document.getElementById('startBtn').disabled = true;
            document.getElementById('resetBtn').disabled = false;
            document.getElementById('gameComplete').style.display = 'none';

            createGameBoard();
            startTimer();
            updateDisplay();
        }

        // Create game board
        function createGameBoard() {
            const gameBoard = document.getElementById('gameBoard');
            gameBoard.innerHTML = '';

            // Create pairs of cards
            currentGameData = [...marineData];
            const cardPairs = [...currentGameData, ...currentGameData];

            // Shuffle cards
            for (let i = cardPairs.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [cardPairs[i], cardPairs[j]] = [cardPairs[j], cardPairs[i]];
            }

            gameState.cards = cardPairs.map((data, index) => ({
                id: index,
                data: data,
                flipped: false,
                matched: false
            }));

            // Create card elements
            gameState.cards.forEach((card, index) => {
                const cardElement = createCardElement(card, index);
                gameBoard.appendChild(cardElement);
            });
        }

        // Create card element
        function createCardElement(card, index) {
            const cardDiv = document.createElement('div');
            cardDiv.className = 'memory-card';
            cardDiv.dataset.cardId = index;

            cardDiv.innerHTML = `
                <div class="card-face card-back">
                    🌊
                </div>
                <div class="card-face card-front">
                    <div class="card-emoji">${card.data.emoji}</div>
                    <div class="card-text">${card.data.name}</div>
                </div>
            `;

            cardDiv.addEventListener('click', () => flipCard(index));
            return cardDiv;
        }

        // Flip card
        function flipCard(cardIndex) {
            if (!gameState.gameActive || !gameState.canFlip) return;

            const card = gameState.cards[cardIndex];
            if (card.flipped || card.matched) return;
            if (gameState.flippedCards.length >= 2) return;

            // Flip the card
            card.flipped = true;
            gameState.flippedCards.push(cardIndex);

            const cardElement = document.querySelector(`[data-card-id="${cardIndex}"]`);
            cardElement.classList.add('flipped');

            // Check for match when 2 cards are flipped
            if (gameState.flippedCards.length === 2) {
                gameState.canFlip = false;
                setTimeout(checkMatch, 1000);
            }
        }

        // Check for match
        function checkMatch() {
            const [firstIndex, secondIndex] = gameState.flippedCards;
            const firstCard = gameState.cards[firstIndex];
            const secondCard = gameState.cards[secondIndex];

            const firstElement = document.querySelector(`[data-card-id="${firstIndex}"]`);
            const secondElement = document.querySelector(`[data-card-id="${secondIndex}"]`);

            if (firstCard.data.name === secondCard.data.name) {
                // Match found
                firstCard.matched = true;
                secondCard.matched = true;
                firstElement.classList.add('matched');
                secondElement.classList.add('matched');

                gameState.matchedPairs++;
                gameState.score += Math.max(1000 - gameState.timeElapsed * 10, 100);

                // Check if game is complete
                if (gameState.matchedPairs === marineData.length) {
                    endGame();
                }
            } else {
                // No match - flip cards back
                firstCard.flipped = false;
                secondCard.flipped = false;
                firstElement.classList.remove('flipped');
                secondElement.classList.remove('flipped');
            }

            gameState.flippedCards = [];
            gameState.canFlip = true;
            updateDisplay();
        }

        // Start timer
        function startTimer() {
            gameState.gameTimer = setInterval(() => {
                gameState.timeElapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
                updateDisplay();
            }, 1000);
        }

        // Update display
        function updateDisplay() {
            const minutes = Math.floor(gameState.timeElapsed / 60);
            const seconds = gameState.timeElapsed % 60;
            document.getElementById('timeDisplay').textContent =
                `${minutes}:${seconds.toString().padStart(2, '0')}`;

            document.getElementById('matchesDisplay').textContent =
                `${gameState.matchedPairs}/${marineData.length}`;

            document.getElementById('scoreDisplay').textContent = gameState.score.toLocaleString();
        }

        // End game
        function endGame() {
            gameState.gameActive = false;
            clearInterval(gameState.gameTimer);

            document.getElementById('startBtn').disabled = false;
            document.getElementById('resetBtn').disabled = true;

            const completeStats = document.getElementById('completeStats');
            completeStats.innerHTML = `
                You matched all ${marineData.length} pairs in ${Math.floor(gameState.timeElapsed / 60)}:${(gameState.timeElapsed % 60).toString().padStart(2, '0')}!<br>
                Final Score: ${gameState.score.toLocaleString()} points
            `;

            document.getElementById('gameComplete').style.display = 'block';
        }

        // Reset game
        function resetGame() {
            gameState.gameActive = false;
            gameState.matchedPairs = 0;
            gameState.timeElapsed = 0;
            gameState.score = 0;
            gameState.flippedCards = [];
            gameState.canFlip = true;

            if (gameState.gameTimer) {
                clearInterval(gameState.gameTimer);
            }

            document.getElementById('startBtn').disabled = false;
            document.getElementById('resetBtn').disabled = true;
            document.getElementById('gameComplete').style.display = 'none';
            document.getElementById('gameBoard').innerHTML = '';

            updateDisplay();
        }

        // Play again function
        function playAgain() {
            document.getElementById('gameComplete').style.display = 'none';
            resetGame();
        }



        // Initialize app when page loads
        document.addEventListener('DOMContentLoaded', initializeApp);

        // Universal Theme Toggle Script
        (function () {
            function applyTheme() {
                const theme = localStorage.getItem('theme') || 'light';
                const body = document.body;
                const html = document.documentElement;

                if (theme === 'dark') {
                    body.classList.add('dark-mode');
                    html.classList.add('dark');
                } else {
                    body.classList.remove('dark-mode');
                    html.classList.remove('dark');
                }

                const toggleBtn = document.getElementById('theme-toggle');
                if (toggleBtn) {
                    toggleBtn.textContent = theme === 'dark' ? '☀️' : '🌙';
                }
            }

            applyTheme();

            document.addEventListener('click', function (e) {
                if (e.target && e.target.id === 'theme-toggle') {
                    const currentTheme = localStorage.getItem('theme') || 'light';
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', newTheme);
                    applyTheme();
                }
            });
        })();
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'991e2dc600243d96',t:'MTc2MTAyMjY5NS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>