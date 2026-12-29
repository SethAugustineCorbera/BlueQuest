<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocean Snakes &amp; Ladders</title>
    <script src="/_sdk/element_sdk.js"></script>
    <style>
        body {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #0891b2 0%, #0e7490 50%, #155e75 100%);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        html {
            height: 100%;
        }

        * {
            box-sizing: border-box;
        }

        .game-wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 15px;
            gap: 15px;
        }

        .header {
            text-align: center;
            flex-shrink: 0;
        }

        .title {
            font-size: 36px;
            color: #ffffff;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
            font-weight: 800;
        }

        .main-content {
            display: flex;
            gap: 20px;
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }

        .board-container {
            flex: 1;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            position: relative;
            min-width: 0;
            overflow: hidden;
        }

        .board-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            min-height: 0;
            overflow: visible;
        }

        .board {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            grid-template-rows: repeat(10, 1fr);
            gap: 4px;
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            padding: 6px;
            border-radius: 16px;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: min(600px, 100%);
            aspect-ratio: 1 / 1;
            height: auto;
        }

        .cell {
            aspect-ratio: 1 / 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            border-radius: 10px;
            position: relative;
            font-weight: 700;
            color: #1e293b;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            transition: all 0.2s ease;
            width: 100%;
            height: 100%;
        }

        .cell.finish {
            background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);
            box-shadow: inset 0 0 20px rgba(234, 179, 8, 0.6), 0 4px 8px rgba(234, 179, 8, 0.4);
        }

        .cell.ladder {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            box-shadow: inset 0 0 10px rgba(16, 185, 129, 0.3);
        }

        .cell.trap {
            background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%);
            box-shadow: inset 0 0 10px rgba(59, 130, 246, 0.3);
        }

        .cell-number {
            font-size: 12px;
            position: absolute;
            top: 4px;
            left: 6px;
            color: #64748b;
            font-weight: 700;
            z-index: 1;
        }

        .cell-icon {
            font-size: 28px;
            margin-top: 4px;
            filter: drop-shadow(1px 1px 2px rgba(0, 0, 0, 0.2));
        }

        .players-group {
            display: flex;
            gap: 2px;
            margin-top: 3px;
            font-size: 32px;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 100%;
            z-index: 5;
            position: relative;
        }

        .player-token {
            animation: bobFloat 2s ease-in-out infinite;
            filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.3));
            line-height: 1;
        }

        @keyframes bobFloat {

            0%,
            100% {
                transform: translateY(0px) scale(1);
            }

            50% {
                transform: translateY(-4px) scale(1.05);
            }
        }

        .player-moving {
            animation: swimMove 0.5s ease-in-out;
        }

        @keyframes swimMove {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            25% {
                transform: scale(1.2) rotate(-5deg);
            }

            50% {
                transform: scale(1.3) rotate(0deg);
            }

            75% {
                transform: scale(1.2) rotate(5deg);
            }
        }

        .cell-destination {
            font-size: 9px;
            color: #475569;
            font-weight: 700;
            margin-top: 2px;
            text-align: center;
            line-height: 1.2;
        }

        .cell-destination.climb {
            color: #059669;
        }

        .cell-destination.fall {
            color: #2563eb;
        }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .turn-indicator {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            padding: 12px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.4);
            animation: turnPulse 2s ease-in-out infinite;
        }

        @keyframes turnPulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 6px 16px rgba(139, 92, 246, 0.4);
            }

            50% {
                transform: scale(1.03);
                box-shadow: 0 8px 20px rgba(139, 92, 246, 0.6);
            }
        }

        .turn-emoji {
            font-size: 36px;
            margin-bottom: 4px;
            display: block;
        }

        .turn-text {
            font-size: 16px;
            font-weight: 700;
        }

        .dice-section {
            text-align: center;
        }

        .dice-display {
            width: 80px;
            height: 80px;
            background: white;
            border: 4px solid #1e293b;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }

        .dice-display.rolling {
            animation: diceRoll 0.6s ease;
        }

        @keyframes diceRoll {
            0% {
                transform: rotate(0deg) scale(1);
            }

            25% {
                transform: rotate(90deg) scale(0.9);
            }

            50% {
                transform: rotate(180deg) scale(1.1);
            }

            75% {
                transform: rotate(270deg) scale(0.9);
            }

            100% {
                transform: rotate(360deg) scale(1);
            }
        }

        .btn {
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-roll {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-roll:hover:not(:disabled) {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(16, 185, 129, 0.4);
        }

        .btn-roll:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .btn-new {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .btn-new:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(245, 158, 11, 0.4);
        }

        .message-box {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            padding: 8px;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            color: #1e40af;
            min-height: 36px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 2px 6px rgba(59, 130, 246, 0.2);
        }

        .scoreboard {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 10px;
            border-radius: 10px;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.1);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .score-row {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 8px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            gap: 4px;
        }

        .score-row.active {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 2px solid #3b82f6;
            transform: scale(1.03);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .score-row.finished {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 2px solid #10b981;
        }

        .player-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 24px;
        }

        .player-name {
            font-size: 12px;
            text-align: center;
        }

        .player-position {
            font-size: 18px;
            color: #1e293b;
            font-weight: 800;
        }

        .rank-badge {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 2px 6px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            margin-top: 2px;
        }

        .legend {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 10px;
            border-radius: 10px;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 600;
            color: #334155;
        }

        .legend-row:last-child {
            margin-bottom: 0;
        }

        .legend-icon {
            font-size: 18px;
        }

        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.88);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-overlay.visible {
            display: flex;
        }

        .modal-box {
            background: white;
            padding: 45px;
            border-radius: 24px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            animation: modalSlideIn 0.4s ease;
        }

        @keyframes modalSlideIn {
            from {
                transform: scale(0.7) translateY(-50px);
                opacity: 0;
            }

            to {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        .modal-emoji {
            font-size: 80px;
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 32px;
            color: #1e293b;
            margin-bottom: 12px;
            font-weight: 800;
        }

        .modal-subtitle {
            font-size: 22px;
            color: #64748b;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .player-select-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
        }

        .player-count-card {
            padding: 25px 15px;
            font-size: 20px;
            font-weight: 700;
            border: 4px solid #3b82f6;
            border-radius: 16px;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            cursor: pointer;
            transition: all 0.3s ease;
            color: #1e293b;
        }

        .player-count-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            border-color: #2563eb;
        }

        .player-preview {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            font-size: 32px;
        }

        .ranking-list {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 20px;
            border-radius: 16px;
            margin: 20px 0;
            text-align: left;
        }

        .ranking-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            margin-bottom: 10px;
            background: white;
            border-radius: 12px;
            font-size: 20px;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .ranking-number {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }

        .ranking-number.gold {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }

        .ranking-number.silver {
            background: linear-gradient(135deg, #cbd5e1 0%, #94a3b8 100%);
        }

        .ranking-number.bronze {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .main-content {
                flex-direction: column;
                overflow-y: auto;
                overflow-x: hidden;
            }

            .sidebar {
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 15px;
                max-height: none;
            }

            .sidebar>* {
                flex: 1 1 calc(50% - 15px);
                min-width: 200px;
            }

            .turn-indicator {
                flex: 1 1 100%;
            }

            .board-container {
                min-height: 400px;
                height: auto;
            }

            .board-wrapper {
                padding: 10px 0;
            }

            .board {
                max-width: min(500px, 100%);
            }
        }

        @media (max-width: 768px) {
            .title {
                font-size: 24px;
            }

            .sidebar {
                flex-direction: column;
            }

            .sidebar>* {
                flex: 1 1 auto;
                min-width: 100%;
            }

            .board-container {
                min-height: 350px;
            }

            .board {
                max-width: min(450px, 95%);
            }

            .cell-number {
                font-size: 9px;
                top: 2px;
                left: 3px;
            }

            .cell-icon {
                font-size: 20px;
            }

            .cell-destination {
                font-size: 8px;
            }

            .players-group {
                font-size: 24px;
            }

            .player-select-grid {
                grid-template-columns: 1fr;
            }

            .turn-emoji {
                font-size: 40px;
            }

            .turn-text {
                font-size: 18px;
            }

            .score-row {
                font-size: 16px;
            }

            .player-label {
                font-size: 24px;
            }

            .player-position {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .game-wrapper {
                padding: 8px;
                gap: 8px;
            }

            .title {
                font-size: 20px;
                padding: 5px;
            }

            .board-container,
            .sidebar {
                padding: 12px;
                border-radius: 12px;
            }

            .board-container {
                min-height: 320px;
            }

            .board {
                gap: 2px;
                padding: 4px;
                max-width: min(380px, 95%);
            }

            .cell-number {
                font-size: 7px;
                top: 1px;
                left: 2px;
            }

            .cell-icon {
                font-size: 16px;
                margin-top: 2px;
            }

            .cell-destination {
                font-size: 6px;
                margin-top: 1px;
            }

            .players-group {
                font-size: 18px;
                gap: 1px;
            }

            .turn-emoji {
                font-size: 32px;
                margin-bottom: 5px;
            }

            .turn-text {
                font-size: 14px;
            }

            .dice-display {
                width: 80px;
                height: 80px;
                font-size: 40px;
                margin-bottom: 12px;
            }

            .btn {
                padding: 12px 18px;
                font-size: 15px;
            }

            .message-box {
                padding: 10px;
                font-size: 13px;
                min-height: 40px;
            }

            .score-row {
                padding: 8px;
                font-size: 14px;
                margin-bottom: 8px;
            }

            .player-label {
                font-size: 20px;
                gap: 6px;
            }

            .player-name {
                font-size: 13px;
            }

            .player-position {
                font-size: 16px;
            }

            .rank-badge {
                font-size: 11px;
                padding: 3px 7px;
            }

            .legend {
                padding: 12px;
            }

            .legend-row {
                font-size: 13px;
                gap: 8px;
                margin-bottom: 8px;
            }

            .legend-icon {
                font-size: 20px;
            }

            .modal-box {
                padding: 25px 15px;
            }

            .modal-emoji {
                font-size: 50px;
                margin-bottom: 15px;
            }

            .modal-title {
                font-size: 22px;
                margin-bottom: 8px;
            }

            .modal-subtitle {
                font-size: 16px;
                margin-bottom: 20px;
            }

            .player-count-card {
                padding: 20px 12px;
                font-size: 17px;
            }

            .player-preview {
                font-size: 26px;
                gap: 5px;
                margin-top: 8px;
            }

            .ranking-list {
                padding: 15px;
                margin: 15px 0;
            }

            .ranking-item {
                padding: 10px;
                font-size: 16px;
                gap: 10px;
            }

            .ranking-number {
                width: 32px;
                height: 32px;
                font-size: 16px;
            }
        }

        @media (max-width: 360px) {
            .title {
                font-size: 18px;
            }

            .board-container {
                min-height: 280px;
            }

            .board {
                max-width: min(340px, 95%);
            }

            .cell-icon {
                font-size: 14px;
            }

            .players-group {
                font-size: 16px;
            }

            .cell-destination {
                font-size: 5px;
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
    <style>
        @view-transition {
            navigation: auto;
        }
    </style>
    <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
    <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
</head>

<body>
    <a href="{{ url('games') }}" class="back-btn">✖</a>
    <div class="game-wrapper">
        <header class="header">
            <h1 class="title" id="gameTitle"> Seaweeds & Whirlpools </h1>
        </header>
        <main class="main-content">
            <div class="board-container">
                <div class="board-wrapper">
                    <div class="board" id="gameBoard"></div>
                </div>
            </div>
            <aside class="sidebar">
                <div class="turn-indicator"><span class="turn-emoji" id="turnEmoji">🐙</span>
                    <div class="turn-text" id="turnText">
                        Player 1's Turn
                    </div>
                </div>
                <div class="dice-section">
                    <div class="dice-display" id="diceDisplay">
                        🎲
                    </div><button class="btn btn-roll" id="rollButton">🎲 Roll Dice</button>
                </div>
                <div class="message-box" id="messageBox">
                    Select number of players to start!
                </div>
                <div class="scoreboard" id="scoreboard"><!-- Dynamic player scores -->
                </div>
                <div class="legend">
                    <div class="legend-row"><span class="legend-icon">🌿</span> <span>Seaweed - Climb Up!</span>
                    </div>
                    <div class="legend-row"><span class="legend-icon">🌀</span> <span>Whirlpool - Pulls Down!</span>
                    </div>
                    <div class="legend-row"><span class="legend-icon">🏁</span> <span>Reach 100 to Finish!</span>
                    </div>
                </div><button class="btn btn-new" id="newGameButton">🔄 New Game</button>
            </aside>
        </main>
        <div class="modal-overlay" id="modalOverlay">
            <div class="modal-box" id="modalContent"><!-- Dynamic modal content -->
            </div>
        </div>
    </div>
    <script>
        const defaultConfig = {
            game_title: "🌊 Ocean Snakes & Ladders 🎲",
            player1_name: "Player 1",
            player2_name: "Player 2",
            player3_name: "Player 3",
            player4_name: "Player 4",
            roll_button_text: "🎲 Roll Dice"
        };

        let config = { ...defaultConfig };

        // Game constants
        const BOARD_SIZE = 100;
        const PLAYER_EMOJIS = ['🐙', '🦑', '⭐', '🐚'];
        const SEAWEED_COUNT = 4;
        const WHIRLPOOL_COUNT = 5;

        // Game state
        let playerCount = 0;
        let playerPositions = [];
        let playerFinished = [];
        let finishOrder = [];
        let currentPlayer = 0;
        let gameActive = false;
        let isRolling = false;
        let seaweeds = {};
        let whirlpools = {};

        // Generate seaweeds with professional placement rules
        function generateSeaweeds() {
            seaweeds = {};
            const usedTiles = new Set([1, 100]);
            const zones = [
                { min: 2, max: 20, count: 1 },
                { min: 21, max: 40, count: 1 },
                { min: 41, max: 60, count: 1 },
                { min: 2, max: 60, count: 1 }
            ];

            zones.forEach(zone => {
                let placed = 0;
                let attempts = 0;
                while (placed < zone.count && attempts < 100) {
                    attempts++;
                    const start = Math.floor(Math.random() * (zone.max - zone.min + 1)) + zone.min;

                    if (usedTiles.has(start)) continue;

                    const climb = Math.floor(Math.random() * 18) + 8;
                    const end = start + climb;

                    if (end > 100 || end > 97 || usedTiles.has(end)) continue;

                    // Check no overlap with whirlpools
                    let valid = true;
                    for (let tile = start; tile <= end; tile++) {
                        if (usedTiles.has(tile)) {
                            valid = false;
                            break;
                        }
                    }

                    if (valid) {
                        seaweeds[start] = end;
                        usedTiles.add(start);
                        usedTiles.add(end);
                        placed++;
                    }
                }
            });

            return usedTiles;
        }

        // Generate whirlpools with professional placement rules
        function generateWhirlpools(usedTiles) {
            whirlpools = {};
            const zones = [
                { min: 80, max: 99, count: 1 },
                { min: 60, max: 79, count: 1 },
                { min: 40, max: 59, count: 1 },
                { min: 20, max: 39, count: 1 },
                { min: 20, max: 99, count: 1 }
            ];

            zones.forEach(zone => {
                let placed = 0;
                let attempts = 0;
                while (placed < zone.count && attempts < 100) {
                    attempts++;
                    const start = Math.floor(Math.random() * (zone.max - zone.min + 1)) + zone.min;

                    if (start < 11 || usedTiles.has(start)) continue;

                    const fall = Math.floor(Math.random() * 20) + 6;
                    const end = start - fall;

                    if (end < 2 || usedTiles.has(end)) continue;

                    // Check no overlap
                    let valid = true;
                    for (let tile = end; tile <= start; tile++) {
                        if (usedTiles.has(tile)) {
                            valid = false;
                            break;
                        }
                    }

                    if (valid) {
                        whirlpools[start] = end;
                        usedTiles.add(start);
                        usedTiles.add(end);
                        placed++;
                    }
                }
            });
        }



        // Render the game board
        function renderBoard() {
            const board = document.getElementById('gameBoard');
            board.innerHTML = '';

            for (let row = 9; row >= 0; row--) {
                for (let col = 0; col < 10; col++) {
                    let cellNum;
                    if (row % 2 === 1) {
                        cellNum = row * 10 + col + 1;
                    } else {
                        cellNum = row * 10 + (9 - col) + 1;
                    }

                    const cell = document.createElement('div');
                    cell.className = 'cell';
                    cell.dataset.cell = cellNum;

                    if (cellNum === 100) {
                        cell.classList.add('finish');
                    } else if (seaweeds[cellNum]) {
                        cell.classList.add('ladder');
                    } else if (whirlpools[cellNum]) {
                        cell.classList.add('trap');
                    }

                    const numSpan = document.createElement('div');
                    numSpan.className = 'cell-number';
                    numSpan.textContent = cellNum;
                    cell.appendChild(numSpan);

                    if (cellNum === 100) {
                        const icon = document.createElement('div');
                        icon.className = 'cell-icon';
                        icon.textContent = '🏁';
                        cell.appendChild(icon);
                    } else if (seaweeds[cellNum]) {
                        const icon = document.createElement('div');
                        icon.className = 'cell-icon';
                        icon.textContent = '🌿';
                        cell.appendChild(icon);

                        const dest = document.createElement('div');
                        dest.className = 'cell-destination climb';
                        dest.textContent = `→${seaweeds[cellNum]}`;
                        cell.appendChild(dest);
                    } else if (whirlpools[cellNum]) {
                        const icon = document.createElement('div');
                        icon.className = 'cell-icon';
                        icon.textContent = '🌀';
                        cell.appendChild(icon);

                        const dest = document.createElement('div');
                        dest.className = 'cell-destination fall';
                        dest.textContent = `→${whirlpools[cellNum]}`;
                        cell.appendChild(dest);
                    }

                    const playersGroup = document.createElement('div');
                    playersGroup.className = 'players-group';

                    for (let i = 0; i < playerCount; i++) {
                        if (playerPositions[i] === cellNum && !playerFinished[i]) {
                            const token = document.createElement('span');
                            token.className = 'player-token';
                            token.textContent = PLAYER_EMOJIS[i];
                            playersGroup.appendChild(token);
                        }
                    }

                    cell.appendChild(playersGroup);
                    board.appendChild(cell);
                }
            }

            updateScoreboard();
        }

        // Update scoreboard
        function updateScoreboard() {
            const scoreboard = document.getElementById('scoreboard');
            scoreboard.innerHTML = '';

            for (let i = 0; i < playerCount; i++) {
                const row = document.createElement('div');
                row.className = 'score-row';

                if (i === currentPlayer && !playerFinished[i] && gameActive) {
                    row.classList.add('active');
                }

                if (playerFinished[i]) {
                    row.classList.add('finished');
                }

                const label = document.createElement('div');
                label.className = 'player-label';
                label.innerHTML = `
          <span>${PLAYER_EMOJIS[i]}</span>
          <span class="player-name">${getPlayerName(i)}</span>
        `;

                if (playerFinished[i]) {
                    const rank = finishOrder.indexOf(i) + 1;
                    const badge = document.createElement('span');
                    badge.className = 'rank-badge';
                    badge.textContent = getRankSuffix(rank);
                    label.appendChild(badge);
                }

                const position = document.createElement('div');
                position.className = 'player-position';
                position.textContent = playerPositions[i];

                row.appendChild(label);
                row.appendChild(position);
                scoreboard.appendChild(row);
            }
        }

        // Get player name from config
        function getPlayerName(playerIdx) {
            const key = `player${playerIdx + 1}_name`;
            return config[key] || defaultConfig[key];
        }

        // Get rank suffix
        function getRankSuffix(rank) {
            if (rank === 1) return '1st';
            if (rank === 2) return '2nd';
            if (rank === 3) return '3rd';
            return `${rank}th`;
        }

        // Update turn indicator
        function updateTurnIndicator() {
            const turnEmoji = document.getElementById('turnEmoji');
            const turnText = document.getElementById('turnText');

            turnEmoji.textContent = PLAYER_EMOJIS[currentPlayer];
            turnText.textContent = `${getPlayerName(currentPlayer)}'s Turn`;
        }

        // Show message
        function showMessage(msg) {
            document.getElementById('messageBox').textContent = msg;
        }

        // Roll dice animation
        function rollDice() {
            return Math.floor(Math.random() * 6) + 1;
        }

        function animateDice(callback) {
            const dice = document.getElementById('diceDisplay');
            dice.classList.add('rolling');

            let count = 0;
            const interval = setInterval(() => {
                dice.textContent = Math.floor(Math.random() * 6) + 1;
                count++;
                if (count > 10) {
                    clearInterval(interval);
                    dice.classList.remove('rolling');
                    callback();
                }
            }, 80);
        }

        // Move player with animation
        async function movePlayer(playerIdx, steps) {
            const startPos = playerPositions[playerIdx];
            let targetPos = startPos + steps;

            if (targetPos > 100) {
                targetPos = 100;
            }

            // Animate step by step
            for (let pos = startPos + 1; pos <= targetPos; pos++) {
                playerPositions[playerIdx] = pos;
                renderBoard();
                await new Promise(resolve => setTimeout(resolve, 300));
            }

            const finalPos = playerPositions[playerIdx];

            // Check for seaweed or whirlpool
            if (seaweeds[finalPos]) {
                const destination = seaweeds[finalPos];
                showMessage(`${getPlayerName(playerIdx)} found seaweed! Climbing from ${finalPos} to ${destination}! 🌿`);

                await new Promise(resolve => setTimeout(resolve, 800));

                // Animate climb
                const climbSteps = Math.ceil((destination - finalPos) / 5);
                for (let pos = finalPos + climbSteps; pos <= destination; pos += climbSteps) {
                    playerPositions[playerIdx] = Math.min(pos, destination);
                    renderBoard();
                    await new Promise(resolve => setTimeout(resolve, 250));
                }
                playerPositions[playerIdx] = destination;
                renderBoard();
            } else if (whirlpools[finalPos]) {
                const destination = whirlpools[finalPos];
                showMessage(`${getPlayerName(playerIdx)} caught in whirlpool! Pulled from ${finalPos} to ${destination}! 🌀`);

                await new Promise(resolve => setTimeout(resolve, 800));

                // Animate fall
                const fallSteps = Math.ceil((finalPos - destination) / 5);
                for (let pos = finalPos - fallSteps; pos >= destination; pos -= fallSteps) {
                    playerPositions[playerIdx] = Math.max(pos, destination);
                    renderBoard();
                    await new Promise(resolve => setTimeout(resolve, 250));
                }
                playerPositions[playerIdx] = destination;
                renderBoard();
            }
        }

        // Check if player finished
        function checkPlayerFinish() {
            if (playerPositions[currentPlayer] >= 100 && !playerFinished[currentPlayer]) {
                playerFinished[currentPlayer] = true;
                finishOrder.push(currentPlayer);

                const rank = finishOrder.length;
                showMessage(`${getPlayerName(currentPlayer)} finished in ${getRankSuffix(rank)} place! 🎉`);

                // Check if all players finished
                if (finishOrder.length === playerCount) {
                    setTimeout(() => showGameOver(), 1500);
                    return true;
                }
            }
            return false;
        }

        // Handle roll button click
        async function handleRoll() {
            if (!gameActive || isRolling || playerFinished[currentPlayer]) return;

            isRolling = true;
            document.getElementById('rollButton').disabled = true;

            animateDice(async () => {
                const roll = rollDice();
                document.getElementById('diceDisplay').textContent = roll;
                showMessage(`${getPlayerName(currentPlayer)} rolled a ${roll}!`);

                await movePlayer(currentPlayer, roll);

                const gameEnded = checkPlayerFinish();

                if (!gameEnded) {
                    setTimeout(() => {
                        // Move to next player who hasn't finished
                        do {
                            currentPlayer = (currentPlayer + 1) % playerCount;
                        } while (playerFinished[currentPlayer]);

                        updateTurnIndicator();
                        updateScoreboard();
                        showMessage(`${getPlayerName(currentPlayer)}'s turn!`);

                        document.getElementById('rollButton').disabled = false;
                        isRolling = false;
                    }, 1200);
                } else {
                    isRolling = false;
                }
            });
        }

        // Show player selection modal
        function showPlayerSelection() {
            const modal = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            content.innerHTML = `
        <div class="modal-emoji">🐙</div>
        <div class="modal-title">Choose Players</div>
        <div class="modal-subtitle">How many players?</div>
        <div class="player-select-grid">
          <div class="player-count-card" onclick="startGame(2)">
            2 Players
            <div class="player-preview">🐙 🦑</div>
          </div>
          <div class="player-count-card" onclick="startGame(3)">
            3 Players
            <div class="player-preview">🐙 🦑 ⭐</div>
          </div>
          <div class="player-count-card" onclick="startGame(4)">
            4 Players
            <div class="player-preview">🐙 🦑 ⭐ 🐚</div>
          </div>
        </div>
      `;

            modal.classList.add('visible');
        }

        // Show game over modal
        function showGameOver() {
            gameActive = false;
            const modal = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            let rankingsHTML = '';
            finishOrder.forEach((playerIdx, index) => {
                const rankClasses = ['gold', 'silver', 'bronze', ''];
                rankingsHTML += `
          <div class="ranking-item">
            <div class="ranking-number ${rankClasses[index] || ''}">${index + 1}</div>
            <div style="font-size: 32px;">${PLAYER_EMOJIS[playerIdx]}</div>
            <div style="flex: 1;">${getPlayerName(playerIdx)}</div>
          </div>
        `;
            });

            content.innerHTML = `
        <div class="modal-emoji">🏆</div>
        <div class="modal-title">Game Over!</div>
        <div class="modal-subtitle">Final Rankings</div>
        <div class="ranking-list">
          ${rankingsHTML}
        </div>
        <button class="btn btn-new" onclick="newGame()">Play Again</button>
      `;

            modal.classList.add('visible');
        }

        // Start new game
        function startGame(numPlayers) {
            playerCount = numPlayers;
            playerPositions = new Array(numPlayers).fill(0);
            playerFinished = new Array(numPlayers).fill(false);
            finishOrder = [];
            currentPlayer = 0;
            gameActive = true;
            isRolling = false;

            const usedTiles = generateSeaweeds();
            generateWhirlpools(usedTiles);

            renderBoard();
            updateTurnIndicator();
            updateScoreboard();

            document.getElementById('diceDisplay').textContent = '🎲';
            document.getElementById('rollButton').disabled = false;
            showMessage(`${getPlayerName(0)} starts! Roll the dice!`);

            document.getElementById('modalOverlay').classList.remove('visible');
        }

        // New game
        function newGame() {
            document.getElementById('modalOverlay').classList.remove('visible');
            showPlayerSelection();
        }

        // Event listeners
        document.getElementById('rollButton').addEventListener('click', handleRoll);
        document.getElementById('newGameButton').addEventListener('click', newGame);

        // Make startGame globally accessible
        window.startGame = startGame;
        window.newGame = newGame;

        // Config handling for Element SDK
        async function onConfigChange(newConfig) {
            config = { ...config, ...newConfig };

            document.getElementById('gameTitle').textContent = config.game_title || defaultConfig.game_title;
            document.getElementById('rollButton').textContent = config.roll_button_text || defaultConfig.roll_button_text;

            if (gameActive) {
                updateTurnIndicator();
                updateScoreboard();
            }
        }

        function mapToCapabilities(cfg) {
            return {
                recolorables: [],
                borderables: [],
                fontEditable: undefined,
                fontSizeable: undefined
            };
        }

        function mapToEditPanelValues(cfg) {
            return new Map([
                ["game_title", cfg.game_title || defaultConfig.game_title],
                ["player1_name", cfg.player1_name || defaultConfig.player1_name],
                ["player2_name", cfg.player2_name || defaultConfig.player2_name],
                ["player3_name", cfg.player3_name || defaultConfig.player3_name],
                ["player4_name", cfg.player4_name || defaultConfig.player4_name],
                ["roll_button_text", cfg.roll_button_text || defaultConfig.roll_button_text]
            ]);
        }

        if (window.elementSdk) {
            window.elementSdk.init({
                defaultConfig,
                onConfigChange,
                mapToCapabilities,
                mapToEditPanelValues
            });
        }

        // Initialize on load
        showPlayerSelection();
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'9a3800c7b426bc4f',t:'MTc2Mzk3NzgzNy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>