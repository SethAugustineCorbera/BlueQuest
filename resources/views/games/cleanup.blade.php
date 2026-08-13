<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trash Catch Battle</title>
  <script src="/_sdk/element_sdk.js"></script>

  <style>
    body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
      width: 100%;
      height: 100%;
    }

    html,
    body {
      height: 100%;
    }

    .game-wrapper {
      width: 100%;
      height: 100%;
      background-color: #87CEEB;
      background-image: url('/images/clean/background.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    .header {
      padding: 20px;
      text-align: center;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .title {

      font-size: 40px;
      font-weight: bold;
      margin: 0 0 15px 0;
      color: #2C3E50;
    }

    .scoreboard {
      display: flex;
      justify-content: space-around;
      max-width: 900px;
      margin: 0 auto;
      gap: 15px;
    }

    .timer-display {
      flex: 1;
      padding: 10px;
      border-radius: 12px;
      font-size: 18px;
      background: #d8d8d8;
      border: 3px solid #454242;
      text-align: center;
    }

    .timer-label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .timer-value {
      font-size: 24px;
      font-weight: bold;
      color: #23a502;
    }

    .missed-display {
      flex: 1;
      padding: 10px;
      border-radius: 12px;
      font-size: 18px;
      background: #d8d8d8;
      border: 3px solid #454242;
      text-align: center;
    }

    .missed-label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .missed-value {
      font-size: 24px;
      font-weight: bold;
      color: #555555;
    }

    .player-score {
      flex: 1;
      padding: 10px;
      border-radius: 12px;
      font-size: 18px;
    }

    .player1-score {
      background: #d8d8d8;
      border: 3px solid #0008ff;
    }

    .player2-score {
      background: #d8d8d8;
      border: 3px solid #ff0000;
    }

    .player-name {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .score-value {
      font-size: 24px;
      font-weight: bold;
    }

    .game-area {
      flex: 1;
      position: relative;
      overflow: hidden;
    }

    .trash-can {
      position: absolute;
      bottom: 20px;
      width: 100px;
      height: 120px;
      font-size: 80px;
      transition: none;
    }

    .trash-can.paralyzed {
      opacity: 0.5;
      filter: grayscale(100%);
    }

    .player1-can {
      left: 100px;
    }

    .player2-can {
      right: 100px;
    }

    .falling-item {
      position: absolute;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .falling-item svg {
      width: 100%;
      height: 100%;
    }

    .falling-item.trap {
      font-size: 40px;
    }



    .instructions-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2000;
    }

    .instructions-overlay.hidden {
      display: none;
    }

    .instructions-modal {
      background: white;
      padding: 40px 50px;
      border-radius: 20px;
      max-width: 600px;
      text-align: center;
      box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
    }

    .instructions-title {
      font-size: 32px;
      font-weight: bold;
      color: #2C3E50;
      margin-bottom: 25px;
    }

    .instructions-content {
      font-size: 18px;
      color: #555;
      line-height: 1.8;
      margin-bottom: 30px;
      text-align: left;
    }

    .instruction-item {
      margin: 15px 0;
      padding-left: 10px;
    }

    .play-btn {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 18px 50px;
      font-size: 24px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
    }

    .play-btn:hover {
      background: #45a049;
      transform: scale(1.05);
    }

    .countdown-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1500;
    }

    .countdown-overlay.hidden {
      display: none;
    }

    .countdown-number {
      font-size: 150px;
      font-weight: bold;
      color: white;
      text-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
      animation: countdownPulse 1s ease-out;
    }

    @keyframes countdownPulse {
      0% {
        transform: scale(0.5);
        opacity: 0;
      }

      50% {
        transform: scale(1.2);
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .winner-banner {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 60px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
      text-align: center;
      display: none;
      z-index: 1000;
    }

    .winner-banner.show {
      display: block;
      animation: popIn 0.5s ease-out;
    }

    @keyframes popIn {
      0% {
        transform: translate(-50%, -50%) scale(0.5);
        opacity: 0;
      }

      100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 1;
      }
    }

    .winner-text {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 20px;
      color: #ff0000;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .top-collector {
      font-size: 20px;
      color: #333;
      margin-bottom: 18px;
    }

    .restart-btn {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 15px 40px;
      font-size: 20px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.3s;
    }

    .restart-btn:hover {
      background: #45a049;
      transform: scale(1.05);
    }

    .back-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      font-size: 2rem;
      font-weight: bold;
      color: rgb(65, 64, 64);
      text-decoration: none;
      z-index: 50;
      transition: transform 0.2s, color 0.3s;
    }

    .back-btn:hover {
      color: #ef4444;
      transform: scale(1.2);
    }
  </style>

  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
</head>

<body>
  <a href="{{ url('games') }}" class="back-btn">✖</a>
  <div class="game-wrapper">
    <div class="instructions-overlay" id="instructionsOverlay">
      <div class="instructions-modal">
        <h2 class="instructions-title">How to Play</h2>
        <div class="instructions-content">
          <div class="instruction-item">
            <strong>Catch the falling trash bags</strong> to earn points!
          </div>
          <div class="instruction-item">
            <strong>Avoid the electric eel</strong> - they paralyze you for 2 seconds!
          </div>
          <div class="instruction-item">
            <strong>Don't let 20 trash bags fall</strong> to the bottom or it's game over!
          </div>
          <div class="instruction-item">
            <strong>Play for 5 minutes</strong> - highest score wins!
          </div>
          <div class="instruction-item">
            <strong>Player 1:</strong> Use A and D keys to move
          </div>
          <div class="instruction-item">
            <strong>Player 2:</strong> Use ← and → arrow keys to move
          </div>
        </div><button class="play-btn" id="playBtn">PLAY</button>
      </div>
    </div>
    <div class="countdown-overlay hidden" id="countdownOverlay">
      <div class="countdown-number" id="countdownNumber">
        3
      </div>
    </div>
    <div class="header">
      <h1 class="title" id="gameTitle">Trash Catch Battle</h1>
      <div class="scoreboard">
        <div class="player-score player1-score">
          <div class="player-name" id="player1Name">
            Player 1
          </div>
          <div class="score-value" id="player1Score">
            0
          </div>
        </div>
        <div class="timer-display">
          <div class="timer-label">
            Time Left
          </div>
          <div class="timer-value" id="timerDisplay">
            5:00
          </div>
        </div>
        <div class="missed-display">
          <div class="missed-label">
            Missed Trash
          </div>
          <div class="missed-value" id="missedDisplay">
            0 / 20
          </div>
        </div>
        <div class="player-score player2-score">
          <div class="player-name" id="player2Name">
            Player 2
          </div>
          <div class="score-value" id="player2Score">
            0
          </div>
        </div>
      </div>
    </div>
    <div class="game-area" id="gameArea">
      <div class="trash-can player1-can" id="player1Can">
        🗑️
      </div>
      <div class="trash-can player2-can" id="player2Can">
        🗑️
      </div>
    </div>
    <div class="winner-banner" id="winnerBanner">
      <div class="winner-text" id="winnerText">
        🏆 Player 1 Wins! 🏆
      </div>
      <div class="top-collector" id="topCollector"></div>
      <button class="restart-btn" id="restartBtn">Play Again</button>
    </div>
  </div>

  <script>
    const defaultConfig = {
      game_title: "Trash Catch Battle",
      player_one_label: "Player 1",
      player_two_label: "Player 2",
      background_color: "#87CEEB",
      surface_color: "#FFFFFF",
      text_color: "#2C3E50",
      primary_action_color: "#4CAF50",
      secondary_action_color: "#FF6B6B",
      font_family: "Comic Sans MS",
      font_size: 16
    };

    let config = {};

    const gameState = {
      player1: { score: 0, x: 100, paralyzed: false },
      player2: { score: 0, x: window.innerWidth - 160, paralyzed: false },
      items: [],
      missedTrash: 0,
      gameOver: false,
      gameStarted: false,
      itemSpeed: 2,
      spawnRate: 400,
      trapChance: 0.2,
      timeLeft: 300,
      timerInterval: null,
      spawnInterval: null
    };

    const keys = {};

    async function onConfigChange(newConfig) {
      const gameTitle = document.getElementById('gameTitle');
      const player1Name = document.getElementById('player1Name');
      const player2Name = document.getElementById('player2Name');
      const gameWrapper = document.querySelector('.game-wrapper');
      const header = document.querySelector('.header');
      const restartBtn = document.querySelector('.restart-btn');
      const title = document.querySelector('.title');

      gameTitle.textContent = newConfig.game_title || defaultConfig.game_title;
      player1Name.textContent = newConfig.player_one_label || defaultConfig.player_one_label;
      player2Name.textContent = newConfig.player_two_label || defaultConfig.player_two_label;

      const bgColor = newConfig.background_color || defaultConfig.background_color;
      gameWrapper.style.background = `linear-gradient(180deg, ${bgColor} 0%, ${lightenColor(bgColor, 20)} 100%)`;

      const surfaceColor = newConfig.surface_color || defaultConfig.surface_color;
      header.style.background = `rgba(${hexToRgb(surfaceColor)}, 0.9)`;

      const textColor = newConfig.text_color || defaultConfig.text_color;
      title.style.color = textColor;

      const primaryColor = newConfig.primary_action_color || defaultConfig.primary_action_color;
      restartBtn.style.background = primaryColor;

      const customFont = newConfig.font_family || defaultConfig.font_family;
      const baseFontStack = 'Arial, sans-serif';
      gameWrapper.style.fontFamily = `${customFont}, ${baseFontStack}`;

      const baseSize = newConfig.font_size || defaultConfig.font_size;
      title.style.fontSize = `${baseSize * 2}px`;
      document.querySelectorAll('.player-score').forEach(el => {
        el.style.fontSize = `${baseSize * 1.125}px`;
      });
      document.querySelectorAll('.score-value').forEach(el => {
        el.style.fontSize = `${baseSize * 1.5}px`;
      });
      document.querySelector('.timer-display').style.fontSize = `${baseSize * 1.125}px`;
      document.querySelector('.timer-value').style.fontSize = `${baseSize * 1.5}px`;
      document.querySelector('.missed-display').style.fontSize = `${baseSize * 1.125}px`;
      document.querySelector('.missed-value').style.fontSize = `${baseSize * 1.5}px`;
      restartBtn.style.fontSize = `${baseSize * 1.25}px`;
      document.querySelector('.winner-text').style.fontSize = `${baseSize * 2.25}px`;
    }

    function hexToRgb(hex) {
      const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
      return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : '255, 255, 255';
    }

    function lightenColor(hex, percent) {
      const num = parseInt(hex.replace('#', ''), 16);
      const r = Math.min(255, ((num >> 16) + Math.round(2.55 * percent)));
      const g = Math.min(255, (((num >> 8) & 0x00FF) + Math.round(2.55 * percent)));
      const b = Math.min(255, ((num & 0x0000FF) + Math.round(2.55 * percent)));
      return `#${((r << 16) | (g << 8) | b).toString(16).padStart(6, '0')}`;
    }

    function lightenColorInline(hex, percent) {
      const num = parseInt(hex.replace('#', ''), 16);
      const r = Math.min(255, ((num >> 16) + Math.round(2.55 * percent)));
      const g = Math.min(255, (((num >> 8) & 0x00FF) + Math.round(2.55 * percent)));
      const b = Math.min(255, ((num & 0x0000FF) + Math.round(2.55 * percent)));
      return `#${((r << 16) | (g << 8) | b).toString(16).padStart(6, '0')}`;
    }

    function updateTimer() {
      if (gameState.timeLeft <= 0) {
        endGame();
        return;
      }

      gameState.timeLeft--;
      const minutes = Math.floor(gameState.timeLeft / 60);
      const seconds = gameState.timeLeft % 60;
      document.getElementById('timerDisplay').textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    }

    function startCountdown() {
      const instructionsOverlay = document.getElementById('instructionsOverlay');
      const countdownOverlay = document.getElementById('countdownOverlay');
      const countdownNumber = document.getElementById('countdownNumber');

      instructionsOverlay.classList.add('hidden');
      countdownOverlay.classList.remove('hidden');

      let count = 3;
      countdownNumber.textContent = count;

      const countdownInterval = setInterval(() => {
        count--;
        if (count > 0) {
          countdownNumber.textContent = count;
          countdownNumber.style.animation = 'none';
          setTimeout(() => {
            countdownNumber.style.animation = 'countdownPulse 1s ease-out';
          }, 10);
        } else {
          countdownNumber.textContent = 'GO!';
          countdownNumber.style.animation = 'none';
          setTimeout(() => {
            countdownNumber.style.animation = 'countdownPulse 1s ease-out';
          }, 10);

          setTimeout(() => {
            countdownOverlay.classList.add('hidden');
            startGame();
          }, 1000);

          clearInterval(countdownInterval);
        }
      }, 1000);
    }

    function startGame() {
      gameState.gameStarted = true;
      gameState.spawnInterval = setInterval(spawnItem, gameState.spawnRate);
      gameState.timerInterval = setInterval(updateTimer, 1000);

      setTimeout(() => gameState.itemSpeed = 3, 60000);
      setTimeout(() => gameState.itemSpeed = 4, 120000);
      setTimeout(() => gameState.itemSpeed = 5, 180000);
    }

    function init() {
      const player1Can = document.getElementById('player1Can');
      const player2Can = document.getElementById('player2Can');

      player1Can.style.left = `${gameState.player1.x}px`;
      player2Can.style.left = `${gameState.player2.x}px`;

      document.addEventListener('keydown', (e) => {
        keys[e.key.toLowerCase()] = true;
      });

      document.addEventListener('keyup', (e) => {
        keys[e.key.toLowerCase()] = false;
      });

      document.getElementById('playBtn').addEventListener('click', startCountdown);
      document.getElementById('restartBtn').addEventListener('click', restartGame);

      setInterval(updateGame, 16);
    }

    function updateGame() {
      if (gameState.gameOver) return;

      updatePlayerPositions();
      updateFallingItems();
    }

    function updatePlayerPositions() {
      const player1Can = document.getElementById('player1Can');
      const player2Can = document.getElementById('player2Can');
      const speed = 8;
      const gameWidth = document.getElementById('gameArea').offsetWidth;

      if (!gameState.player1.paralyzed) {
        if (keys['a'] && gameState.player1.x > 0) {
          gameState.player1.x -= speed;
        }
        if (keys['d'] && gameState.player1.x < gameWidth - 100) {
          gameState.player1.x += speed;
        }
        player1Can.style.left = `${gameState.player1.x}px`;
      }

      if (!gameState.player2.paralyzed) {
        if (keys['arrowleft'] && gameState.player2.x > 0) {
          gameState.player2.x -= speed;
        }
        if (keys['arrowright'] && gameState.player2.x < gameWidth - 100) {
          gameState.player2.x += speed;
        }
        player2Can.style.left = `${gameState.player2.x}px`;
      }
    }

    function spawnItem() {
      if (gameState.gameOver) return;

      const gameArea = document.getElementById('gameArea');
      const isTrap = Math.random() < gameState.trapChance;

      const item = document.createElement('div');
      item.className = 'falling-item' + (isTrap ? ' trap' : '');

      if (isTrap) {
        // Use eel image for trap
        item.innerHTML = `<img src="/images/clean/eel.png" alt="trap" style="width:100%;height:100%;object-fit:contain;display:block;" />`;
      } else {
        // Use the trash image from public images folder
        // Path: /images/clean/trash.png (served from `public/images/clean/trash.png`)
        item.innerHTML = `<img src="/images/clean/trash.png" alt="trash" style="width:100%;height:100%;object-fit:contain;display:block;" />`;
      }

      item.dataset.isTrap = isTrap;
      item.style.left = `${Math.random() * (gameArea.offsetWidth - 50)}px`;
      item.style.top = '0px';

      gameArea.appendChild(item);
      gameState.items.push({ element: item, y: 0, isTrap });
    }

    function updateFallingItems() {
      const gameArea = document.getElementById('gameArea');
      const gameHeight = gameArea.offsetHeight;

      gameState.items.forEach((item, index) => {
        item.y += gameState.itemSpeed;
        item.element.style.top = `${item.y}px`;

        if (item.y > gameHeight) {
          if (!item.isTrap) {
            gameState.missedTrash++;
            document.getElementById('missedDisplay').textContent = `${gameState.missedTrash} / 20`;
            if (gameState.missedTrash >= 20) {
              endGame();
            }
          }
          item.element.remove();
          gameState.items.splice(index, 1);
          return;
        }

        checkCollision(item);
      });
    }

    function checkCollision(item) {
      const itemRect = item.element.getBoundingClientRect();
      const player1Rect = document.getElementById('player1Can').getBoundingClientRect();
      const player2Rect = document.getElementById('player2Can').getBoundingClientRect();

      if (isColliding(itemRect, player1Rect)) {
        handleCatch(1, item);
      } else if (isColliding(itemRect, player2Rect)) {
        handleCatch(2, item);
      }
    }

    function isColliding(rect1, rect2) {
      return !(rect1.right < rect2.left ||
        rect1.left > rect2.right ||
        rect1.bottom < rect2.top ||
        rect1.top > rect2.bottom);
    }

    function handleCatch(player, item) {
      if (item.isTrap) {
        paralyzePlayer(player);
      } else {
        if (player === 1) {
          gameState.player1.score++;
          document.getElementById('player1Score').textContent = gameState.player1.score;
        } else {
          gameState.player2.score++;
          document.getElementById('player2Score').textContent = gameState.player2.score;
        }
      }

      item.element.remove();
      const itemIndex = gameState.items.indexOf(item);
      if (itemIndex > -1) {
        gameState.items.splice(itemIndex, 1);
      }
    }

    function paralyzePlayer(player) {
      if (player === 1) {
        gameState.player1.paralyzed = true;
        document.getElementById('player1Can').classList.add('paralyzed');
        setTimeout(() => {
          gameState.player1.paralyzed = false;
          document.getElementById('player1Can').classList.remove('paralyzed');
        }, 2000);
      } else {
        gameState.player2.paralyzed = true;
        document.getElementById('player2Can').classList.add('paralyzed');
        setTimeout(() => {
          gameState.player2.paralyzed = false;
          document.getElementById('player2Can').classList.remove('paralyzed');
        }, 2000);
      }
    }

    function endGame() {
      gameState.gameOver = true;
      clearInterval(gameState.timerInterval);
      clearInterval(gameState.spawnInterval);

      const winnerBanner = document.getElementById('winnerBanner');
      const winnerText = document.getElementById('winnerText');
      const topCollector = document.getElementById('topCollector');

      // Determine main result message
      if (gameState.missedTrash >= 20) {
        winnerText.textContent = `Game Completed! Too Much Trash Missed!`;
      } else if (gameState.player1.score > gameState.player2.score) {
        winnerText.textContent = ` ${config.player_one_label || defaultConfig.player_one_label} Wins! `;
      } else if (gameState.player2.score > gameState.player1.score) {
        winnerText.textContent = ` ${config.player_two_label || defaultConfig.player_two_label} Wins! `;
      } else {
        winnerText.textContent = ` It's a Tie! `;
      }

      // Show the top collector (most collected trash)
      const p1Score = gameState.player1.score;
      const p2Score = gameState.player2.score;
      if (p1Score > p2Score) {
        topCollector.textContent = `Top Collector: ${config.player_one_label || defaultConfig.player_one_label} — ${p1Score} trash collected`;
      } else if (p2Score > p1Score) {
        topCollector.textContent = `Top Collector: ${config.player_two_label || defaultConfig.player_two_label} — ${p2Score} trash collected`;
      } else {
        topCollector.textContent = `It's a tie — ${p1Score} each`;
      }

      winnerBanner.classList.add('show');
    }

    function restartGame() {
      clearInterval(gameState.timerInterval);
      clearInterval(gameState.spawnInterval);

      gameState.player1.score = 0;
      gameState.player2.score = 0;
      gameState.player1.x = 100;
      gameState.player2.x = window.innerWidth - 160;
      gameState.player1.paralyzed = false;
      gameState.player2.paralyzed = false;
      gameState.gameOver = false;
      gameState.gameStarted = false;
      gameState.itemSpeed = 2;
      gameState.missedTrash = 0;
      gameState.timeLeft = 300;

      document.getElementById('player1Score').textContent = '0';
      document.getElementById('player2Score').textContent = '0';
      document.getElementById('timerDisplay').textContent = '5:00';
      document.getElementById('missedDisplay').textContent = '0 / 20';
      document.getElementById('winnerBanner').classList.remove('show');
      document.getElementById('instructionsOverlay').classList.remove('hidden');

      gameState.items.forEach(item => item.element.remove());
      gameState.items = [];

      document.getElementById('player1Can').classList.remove('paralyzed');
      document.getElementById('player2Can').classList.remove('paralyzed');
    }

    if (window.elementSdk) {
      window.elementSdk.init({
        defaultConfig,
        onConfigChange,
        mapToCapabilities: (config) => ({
          recolorables: [
            {
              get: () => config.background_color || defaultConfig.background_color,
              set: (value) => {
                config.background_color = value;
                window.elementSdk.setConfig({ background_color: value });
              }
            },
            {
              get: () => config.surface_color || defaultConfig.surface_color,
              set: (value) => {
                config.surface_color = value;
                window.elementSdk.setConfig({ surface_color: value });
              }
            },
            {
              get: () => config.text_color || defaultConfig.text_color,
              set: (value) => {
                config.text_color = value;
                window.elementSdk.setConfig({ text_color: value });
              }
            },
            {
              get: () => config.primary_action_color || defaultConfig.primary_action_color,
              set: (value) => {
                config.primary_action_color = value;
                window.elementSdk.setConfig({ primary_action_color: value });
              }
            },
            {
              get: () => config.secondary_action_color || defaultConfig.secondary_action_color,
              set: (value) => {
                config.secondary_action_color = value;
                window.elementSdk.setConfig({ secondary_action_color: value });
              }
            }
          ],
          borderables: [],
          fontEditable: {
            get: () => config.font_family || defaultConfig.font_family,
            set: (value) => {
              config.font_family = value;
              window.elementSdk.setConfig({ font_family: value });
            }
          },
          fontSizeable: {
            get: () => config.font_size || defaultConfig.font_size,
            set: (value) => {
              config.font_size = value;
              window.elementSdk.setConfig({ font_size: value });
            }
          }
        }),
        mapToEditPanelValues: (config) => new Map([
          ["game_title", config.game_title || defaultConfig.game_title],
          ["player_one_label", config.player_one_label || defaultConfig.player_one_label],
          ["player_two_label", config.player_two_label || defaultConfig.player_two_label]
        ])
      });

      config = window.elementSdk.config;
    }

    init();
  </script>
  <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'9a384c0bf5fa9cf0',t:'MTc2Mzk4MDkxOS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
</body>

</html>