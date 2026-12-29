<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Ocean Battle: Cleaner vs Trasher</title>
    <style>
        :root {
            --panel-bg: rgba(255, 255, 255, 0.92);
            --ui-z: 120;
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Roboto, "Comic Sans MS", Arial;
            background: linear-gradient(to bottom, #87CEEB 0%, #1e6091 50%, #0f4c75 100%);
            height: 100vh;
            overflow: hidden;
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
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            /* background image placeholder - set your ocean/background image here */
            background: url("{{ asset('images/clean/backgroundclean.svg') }}") center/cover no-repeat;
        }

        /* top UI */
        .ui-top {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 16px;
            background: var(--panel-bg);
            padding: 8px 14px;
            border-radius: 14px;
            z-index: var(--ui-z);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
        }

        #timer {
            font-weight: 700
        }

        /* player panels */
        .player-ui {
            position: absolute;
            bottom: 14px;
            background: var(--panel-bg);
            padding: 12px;
            border-radius: 12px;
            z-index: var(--ui-z);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14);
        }

        .player1-ui {
            left: 12px;
            border-left: 6px solid #27ae60
        }

        .player2-ui {
            right: 12px;
            border-left: 6px solid #e74c3c
        }

        .player-name {
            font-weight: 700;
            margin-bottom: 6px
        }

        .score {
            font-weight: 600;
            margin-bottom: 8px
        }

        .skills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 8px
        }

        .skill-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 700
        }

        .skill-icon {
            width: 22px;
            height: 22px;
            object-fit: contain
        }

        .cleaner-skill {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white
        }

        .trasher-skill {
            background: linear-gradient(135deg, #e74c3c, #ec7063);
            color: white
        }

        .control-btn {
            padding: 8px 10px;
            border-radius: 8px;
            border: none;
            background: #fff;
            font-weight: 700;
            cursor: pointer
        }

        .controls {
            display: flex;
            gap: 6px;
            margin-top: 6px;
            flex-wrap: wrap
        }

        /* boats / items */
        .boat {
            position: absolute;
            top: 150px;
            width: 220px;
            height: auto;
            z-index: 60;
            pointer-events: none
        }

        .claw-img {
            position: absolute;
            width: 44px;
            height: 44px;
            z-index: 70;
            pointer-events: none;
            margin-top: 20px;
            margin-left: -3px
        }

        .trash-img {
            position: absolute;
            width: 34px;
            height: 34px;
            z-index: 50;
            pointer-events: none
        }

        /* game over */
        .game-over {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background: var(--panel-bg);
            padding: 28px;
            border-radius: 14px;
            z-index: 999;
            display: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.28);
        }

        .restart-btn {
            margin-top: 12px;
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            background: #3498db;
            color: #fff;
            cursor: pointer;
            font-weight: 700
        }

        /* cooldown label */
        .cd {
            margin-left: 6px;
            font-size: 12px;
            opacity: 0.95
        }

        /* small responsive tweaks */
        @media (max-width:1300px) {
            #gameContainer {
                display: none;
            }

            #not {
                justify-content: center;
                text-align: center;
                color: white;
                position: absolute;
                margin-left: 180px;
                margin-top: 500px;
            }



        }

        @media (max-width: 768px) {
            #gameContainer {
                display: none;
            }

            #not {
                justify-content: center;
                text-align: center;
                color: white;
                position: absolute;
                margin-left: 10px;
                margin-top: 400px;
            }


        }

        .wire-img {
            position: absolute;
            width: 4px;
            /* adjust to match your wire image thickness */
            transform-origin: top center;
            z-index: 55;
            pointer-events: none;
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

        /* Intro overlay styles */
        .intro-overlay {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 24px;
        }

        .intro-card {
            max-width: 820px;
            width: 100%;
            background: var(--panel-bg);
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            color: #06283D;
        }

        .intro-card h2 {
            margin-top: 0
        }

        .start-btn {
            padding: 10px 18px;
            border-radius: 10px;
            border: none;
            font-weight: 800;
            background: linear-gradient(90deg, #06b6d4, #3b82f6);
            color: white;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <a href="{{ url('games') }}" class="back-btn">✖</a>
    <div id="gameContainer" class="game-container">
        <div class="ui-top">
            <div id="gameTitle">Ocean Battle: Cleaner vs Trasher</div>
            <div id="timer">300s</div>
        </div>

        <!-- Player UIs -->
        <div class="player-ui player1-ui" id="cleanerPanel">
            <div class="player-name" id="cleanerName">Ocean Cleaner</div>
            <div class="score" id="cleanerScore">Life: 10</div>
            <div class="skills" id="cleanerSkills">
                <button class="skill-btn cleaner-skill" id="netSkill"> Net (Q) <span class="count"
                        id="netCount">3</span><span class="cd" id="netCD"></span></button>
                <button class="skill-btn cleaner-skill" id="bigClawSkill"> BigClaw (W) <span class="count"
                        id="bigClawCount">2</span><span class="cd" id="bigClawCD"></span></button>
                <button class="skill-btn cleaner-skill" id="fastClawSkill"> FastClaw (E) <span class="count"
                        id="fastClawCount">2</span><span class="cd" id="fastClawCD"></span></button>
            </div>
            <div class="controls">
                <button class="control-btn" id="cleanerLeft">←</button>
                <button class="control-btn" id="cleanerDrop">Drop Claw (S)</button>
                <button class="control-btn" id="cleanerRight">→</button>
                <button class="control-btn" id="recallClaw">Recall (R)</button>
            </div>
        </div>

        <div class="player-ui player2-ui" id="trasherPanel">
            <div class="player-name" id="trasherName">Ocean Trasher</div>
            <div class="score" id="trasherScore">Life: 10</div>
            <div class="skills" id="trasherSkills">
                <button class="skill-btn trasher-skill" id="multiThrowSkill">MultiThrow (7) <span class="count"
                        id="multiThrowCount">3</span><span class="cd" id="multiThrowCD"></span></button>
                <button class="skill-btn trasher-skill" id="dynamiteSkill"> Dynamite (8) <span class="count"
                        id="dynamiteCount">2</span><span class="cd" id="dynamiteCD"></span></button>
                <button class="skill-btn trasher-skill" id="fastThrowSkill"> FastThrow (9) <span class="count"
                        id="fastThrowCount">2</span><span class="cd" id="fastThrowCD"></span></button>
            </div>
            <div class="controls">
                <button class="control-btn" id="trasherLeft">←</button>
                <button class="control-btn" id="trasherThrow">Throw (5)</button>
                <button class="control-btn" id="trasherRight">→</button>
            </div>
        </div>

        <!-- Boats (image placeholders) -->
        <img id="cleanerBoat" class="boat" src="{{ asset('images/clean/cleaner.svg') }}" alt="cleaner boat"
            style="left:200px;">
        <img id="trasherBoat" class="boat" src="{{ asset('images/clean/trasher.svg') }}" alt="trasher boat"
            style="left:600px;">

        <!-- containers for dynamic objects -->
        <div id="effectsLayer"></div>
        <div id="itemsLayer"></div>

        <!-- Game over modal -->
        <div class="game-over" id="gameOver">
            <h2 id="gameOverTitle">Game Over!</h2>
            <p id="gameOverMessage"></p>
            <button class="restart-btn" id="restartBtn">Play Again</button>
        </div>
    </div>


    <h1 id="not">Your device is not applicable to this game.</h1>

    <!-- Intro overlay shown before starting the game -->
    <div id="introOverlay" class="intro-overlay" style="display:block;">
        <div class="intro-card">
            <h2>Ocean Battle — How to Play</h2>
            <p>Two players: <strong>Cleaner</strong> vs <strong>Trasher</strong>.</p>
            <ul>
                <li><strong>Cleaner</strong>: Move with <code>A</code>/<code>D</code>, Drop/Recall Claw with
                    <code>S</code>, Skills: <code>Q</code>/<code>W</code>/<code>E</code>.
                </li>
                <li><strong>Trasher</strong>: Move with <code>◀</code>/<code>▶</code> (or num 4/6), Throw with
                    <code>5</code>, Skills: <code>7</code>/<code>8</code>/<code>9</code>.
                </li>
                <li>Collect/destroy trash to reduce opponent life. Game ends when time runs out or a player's life
                    reaches 0.</li>
            </ul>
            <div style="text-align:center; margin-top:12px;">
                <button id="startGameBtn" class="start-btn">Start Game</button>
            </div>
        </div>
    </div>


    <script>/* game.js
   - All visuals use placeholder image path: "{{ asset('images/LogoD/Easy.png') }}"
            - Replace src strings with your correct image files for background, boats, claw, trash types, skill icons
                */

const gameContainer = document.getElementById('gameContainer');
        const itemsLayer = document.getElementById('itemsLayer');
        const effectsLayer = document.getElementById('effectsLayer');

        let gameState = {
            timeLeft: 300,
            cleanerLife: 10,
            trasherLife: 10,
            cleanerPos: 200,
            trasherPos: 600,
            claw: null,           // {el, y, returning, intervalId}
            trashList: [],       // {el, x, y, sinkId}
            skills: {
                cleaner: { net: 3, bigClaw: 2, fastClaw: 2 },
                trasher: { multiThrow: 3, dynamite: 2, fastThrow: 2 }
            },
            cooldowns: {
                net: 0, bigClaw: 0, fastClaw: 0,
                multiThrow: 0, dynamite: 0, fastThrow: 0
            },
            effects: { cleanerFast: false, bigClawActive: false, trasherFast: false },
            canThrow: true,      // prevents long press spam for trasher
            lastKeyDown: {},     // for edge-detection on keys
            gameRunning: false,
            loops: []
        };

        /* -------------------------
           Utility helpers
           -------------------------*/
        function $(id) { return document.getElementById(id) }
        function clamp(v, a, b) { return Math.max(a, Math.min(b, v)) }

        /* -------------------------
           UI updates
           -------------------------*/
        function updateUI() {
            $('timer').textContent = `${gameState.timeLeft}s`;
            $('cleanerScore').textContent = `Life: ${gameState.cleanerLife}`;
            $('trasherScore').textContent = `Life: ${gameState.trasherLife}`;

            // counts
            $('netCount').textContent = gameState.skills.cleaner.net;
            $('bigClawCount').textContent = gameState.skills.cleaner.bigClaw;
            $('fastClawCount').textContent = gameState.skills.cleaner.fastClaw;

            $('multiThrowCount').textContent = gameState.skills.trasher.multiThrow;
            $('dynamiteCount').textContent = gameState.skills.trasher.dynamite;
            $('fastThrowCount').textContent = gameState.skills.trasher.fastThrow;

            // cooldowns shown as seconds if >0
            ['net', 'bigClaw', 'fastClaw', 'multiThrow', 'dynamite', 'fastThrow'].forEach(k => {
                const el = $(k + 'CD'), cd = gameState.cooldowns[k];
                el.textContent = cd > 0 ? `${cd}s` : '';
                const btn = $(k + (k.startsWith('multi') ? 'Skill' : (k === 'dynamite' ? 'Skill' : (k === 'fastThrow' ? 'Skill' : k + 'Skill'))));
                if (btn) btn.disabled = (cd > 0 || (k === 'net' && gameState.skills.cleaner.net <= 0) || (k === 'bigClaw' && gameState.skills.cleaner.bigClaw <= 0) || (k === 'fastClaw' && gameState.skills.cleaner.fastClaw <= 0) || (k === 'multiThrow' && gameState.skills.trasher.multiThrow <= 0) || (k === 'dynamite' && gameState.skills.trasher.dynamite <= 0) || (k === 'fastThrow' && gameState.skills.trasher.fastThrow <= 0));
            });
        }

        /* -------------------------
           Movement helpers
           -------------------------*/
        function setBoatPositions() {
            $('cleanerBoat').style.left = gameState.cleanerPos + 'px';
            $('trasherBoat').style.left = gameState.trasherPos + 'px';
        }

        /* continuous movement using keys held down */
        const held = {};
        function startMovementLoop() {
            const id = setInterval(() => {
                if (!gameState.gameRunning) return;
                let moved = false;
                const speed = 8;
                if (held['a'] || held['A']) { gameState.cleanerPos = clamp(gameState.cleanerPos - speed, 0, window.innerWidth - 120); moved = true; }
                if (held['d'] || held['D']) { gameState.cleanerPos = clamp(gameState.cleanerPos + speed, 0, window.innerWidth - 120); moved = true; }
                if (held['ArrowLeft'] || held['4']) { gameState.trasherPos = clamp(gameState.trasherPos - speed, 0, window.innerWidth - 120); moved = true; }
                if (held['ArrowRight'] || held['6']) { gameState.trasherPos = clamp(gameState.trasherPos + speed, 0, window.innerWidth - 120); moved = true; }
                if (moved) setBoatPositions();
            }, 16);
            gameState.loops.push(id);
        }

        /* -------------------------
           Trash creation & sinking
           -------------------------*/
        function createTrashAt(x, y, type = 'bottle') {
            const img = document.createElement('img');
            img.src = "{{ asset('images/clean/trash.png') }}"; // placeholder - replace per type if you want
            img.className = 'trash-img';
            img.style.left = x + 'px';
            img.style.top = y + 'px';
            itemsLayer.appendChild(img);

            const obj = { el: img, x, y };
            gameState.trashList.push(obj);

            // sinking loop
            const sinkId = setInterval(() => {
                if (!gameState.gameRunning) { clearInterval(sinkId); return; }
                obj.y += 1.6; // sinking speed
                img.style.top = obj.y + 'px';
                // if reaches bottom -> remove and penalize cleaner
                if (obj.y > window.innerHeight - 100) {
                    removeTrash(obj);
                    gameState.cleanerLife--;
                    updateUI();
                    if (gameState.cleanerLife <= 0) endGame('trasher');
                    clearInterval(sinkId);
                }
            }, 60);
            obj.sinkId = sinkId;
            return obj;
        }
        function removeTrash(obj) {
            if (!obj) return;
            try { if (obj.el && obj.el.parentNode) obj.el.parentNode.removeChild(obj.el); } catch { }
            gameState.trashList = gameState.trashList.filter(t => t !== obj);
            if (obj.sinkId) clearInterval(obj.sinkId);
        }

        /* -------------------------
           Claw logic: drop, detect collisions, return, recall
           -------------------------*/
        function dropClaw() {
            try {
                if (!gameState.gameRunning) return;

                // toggle recall if claw exists
                if (gameState.claw) {
                    if (!gameState.claw.returning) {
                        gameState.claw.returning = true;
                    }
                    return;
                }

                // ---- GET BOAT POSITION ----
                const boat = document.getElementById('cleanerBoat');
                const boatRect = boat.getBoundingClientRect();

                // boat bottom center where claw + rope should originate
                const boatBottomY = boatRect.bottom;
                const boatCenterX = boatRect.left + boatRect.width / 2;

                // ---- CREATE CLAW ----
                const clawImg = document.createElement('img');
                clawImg.src = "{{ asset('images/clean/claw.png') }}";
                clawImg.className = 'claw-img';

                // start claw at boat bottom center
                clawImg.style.left = (boatCenterX - 20) + 'px'; // adjust centering based on claw width
                clawImg.style.top = boatBottomY + 'px';

                itemsLayer.appendChild(clawImg);

                // ---- CREATE ROPE ----
                const wireImg = document.createElement('img');
                wireImg.src = "{{ asset('images/clean/rope.png') }}";
                wireImg.className = 'wire-img';

                wireImg.style.left = (boatCenterX - 2) + 'px';
                wireImg.style.top = boatBottomY + 'px';
                wireImg.style.height = '0px';
                wireImg.style.objectFit = 'cover';

                itemsLayer.appendChild(wireImg);

                // ---- INITIALIZE CLAW STATE ----
                gameState.claw = {
                    el: clawImg,
                    wire: wireImg,
                    y: boatBottomY,
                    returning: false,
                    intervalId: null
                };

                const speedDown = gameState.effects.cleanerFast ? 10 : 6;
                const speedUp = gameState.effects.cleanerFast ? 16 : 10;
                const collisionSize = gameState.effects.bigClawActive ? 70 : 44;

                // ---- ANIMATION LOOP ----
                const intervalId = setInterval(() => {
                    try {
                        const clawState = gameState.claw;
                        if (!clawState) {
                            clearInterval(intervalId);
                            return;
                        }

                        // update boat position (boat can move)
                        const boatRectNow = boat.getBoundingClientRect();
                        const boatBottomNow = boatRectNow.bottom;
                        const boatCenterNow = boatRectNow.left + boatRectNow.width / 2;

                        // keep claw horizontally aligned to boat
                        clawState.el.style.left = (boatCenterNow - 20) + 'px';

                        // ---- MOVE DOWN ----
                        if (!clawState.returning) {
                            clawState.y += speedDown;
                            clawState.el.style.top = clawState.y + 'px';

                            // collision with trash
                            const clawRect = clawState.el.getBoundingClientRect();
                            for (let t of [...gameState.trashList]) {
                                if (!t || !t.el) continue;

                                const tr = t.el.getBoundingClientRect();

                                const dx = Math.abs((clawRect.left + clawRect.width / 2) - (tr.left + tr.width / 2));
                                const dy = Math.abs((clawRect.top + clawRect.height / 2) - (tr.top + tr.height / 2));

                                if (dx < collisionSize && dy < collisionSize) {
                                    removeTrash(t);
                                    gameState.trasherLife = Math.max(0, gameState.trasherLife - 1);
                                    updateUI();
                                }
                            }

                            // hit ocean floor → return
                            if (clawState.y > window.innerHeight - 120) {
                                clawState.returning = true;
                            }

                        } else {
                            // ---- MOVE UP ----
                            clawState.y -= speedUp;
                            clawState.el.style.top = clawState.y + 'px';

                            // reached boat bottom → destroy claw + rope
                            if (clawState.y <= boatBottomNow) {
                                clawState.el.remove();
                                clawState.wire.remove();
                                clearInterval(intervalId);
                                gameState.claw = null;
                                return;
                            }
                        }

                        // ---- UPDATE ROPE LENGTH ----
                        const clawMidY = clawState.y + clawState.el.offsetHeight / 2;
                        const ropeLen = Math.max(0, clawMidY - boatBottomNow);

                        clawState.wire.style.left = (boatCenterNow - 2) + 'px';
                        clawState.wire.style.top = boatBottomNow + 'px';
                        clawState.wire.style.height = ropeLen + 'px';

                    } catch (err) {
                        console.error('dropClaw interval error', err);
                    }
                }, 36);

                gameState.claw.intervalId = intervalId;

            } catch (err) {
                console.error('dropClaw error', err);
            }
        }



        /* recall claw manually */
        function recallClaw() {
            if (gameState.claw && !gameState.claw.returning) {
                gameState.claw.returning = true;
            }
        }

        /* remove existing claw immediately (used on restart) */
        function forceRemoveClaw() {
            if (gameState.claw) {
                try { if (gameState.claw.el && gameState.claw.el.parentNode) gameState.claw.el.parentNode.removeChild(gameState.claw.el); } catch { }
                if (gameState.claw.intervalId) clearInterval(gameState.claw.intervalId);
                gameState.claw = null;
            }
        }

        /* -------------------------
           Skills
           - Each skill reduces count and sets a cooldown (sec)
           - Cooldown ticks down every second by game loop
           -------------------------*/
        function useNet() {
            if (gameState.cooldowns.net > 0 || gameState.skills.cleaner.net <= 0) return;
            gameState.skills.cleaner.net--;
            gameState.cooldowns.net = 15;
            // show net area (visual)
            const net = document.createElement('div');
            net.style.position = 'absolute';
            const netWidth = 220; const netHeight = 260;
            const left = Math.max(0, gameState.cleanerPos - 60);
            net.style.left = left + 'px';
            net.style.top = '180px';
            net.style.width = netWidth + 'px';
            net.style.height = netHeight + 'px';
            net.style.border = '3px solid rgba(39,174,96,0.6)';
            net.style.borderRadius = '10px';
            net.style.zIndex = 200;
            net.style.pointerEvents = 'none';
            effectsLayer.appendChild(net);
            setTimeout(() => { if (net.parentNode) net.parentNode.removeChild(net); }, 900);

            // remove trash within area only
            const radiusX = netWidth;
            gameState.trashList.slice().forEach(t => {
                const tx = parseInt(t.el.style.left);
                if (Math.abs(tx - gameState.cleanerPos) < radiusX) {
                    removeTrash(t);
                    gameState.trasherLife--;
                }
            });
            updateUI();
        }

        function useBigClaw() {
            if (gameState.cooldowns.bigClaw > 0 || gameState.skills.cleaner.bigClaw <= 0) return;
            gameState.skills.cleaner.bigClaw--;
            gameState.cooldowns.bigClaw = 20;
            gameState.effects.bigClawActive = true;
            // effect duration
            setTimeout(() => { gameState.effects.bigClawActive = false; }, 15000);
        }

        function useFastClaw() {
            if (gameState.cooldowns.fastClaw > 0 || gameState.skills.cleaner.fastClaw <= 0) return;
            gameState.skills.cleaner.fastClaw--;
            gameState.cooldowns.fastClaw = 25;
            gameState.effects.cleanerFast = true;
            setTimeout(() => { gameState.effects.cleanerFast = false; }, 12000);
        }

        function useMultiThrow() {
            if (gameState.cooldowns.multiThrow > 0 || gameState.skills.trasher.multiThrow <= 0) return;
            gameState.skills.trasher.multiThrow--;
            gameState.cooldowns.multiThrow = 18;
            // create multiple trash in spread
            for (let i = 0; i < 7; i++) {
                setTimeout(() => {
                    createTrashAt(gameState.trasherPos + 40 + (i - 3) * 28, 260, (i % 2 === 0 ? 'bottle' : 'plastic'));
                }, i * 120);
            }
        }

        function useDynamite() {
            if (gameState.cooldowns.dynamite > 0 || gameState.skills.trasher.dynamite <= 0) return;
            gameState.skills.trasher.dynamite--;
            gameState.cooldowns.dynamite = 30;
            // explosion pattern
            const centerX = gameState.trasherPos + 40;
            const centerY = 250;
            for (let i = 0; i < 12; i++) {
                setTimeout(() => {
                    const angle = (i / 12) * Math.PI * 2;
                    const dist = 60 + Math.random() * 60;
                    const x = centerX + Math.cos(angle) * dist;
                    const y = centerY + Math.sin(angle) * dist;
                    createTrashAt(x, y, 'can');
                }, i * 80);
            }
        }

        function useFastThrow() {
            if (gameState.cooldowns.fastThrow > 0 || gameState.skills.trasher.fastThrow <= 0) return;
            gameState.skills.trasher.fastThrow--;
            gameState.cooldowns.fastThrow = 22;
            gameState.effects.trasherFast = true;
            setTimeout(() => { gameState.effects.trasherFast = false; }, 15000);
        }

        /* -------------------------
           Throwing trash (one per press)
           - prevents holding the key down to spam
           -------------------------*/
        function throwTrash() {
            if (!gameState.gameRunning || !gameState.canThrow) return;
            gameState.canThrow = false;

            const count = gameState.effects.trasherFast ? 2 : 1;
            for (let i = 0; i < count; i++) {
                setTimeout(() => createTrashAt(gameState.trasherPos + 40 + (i * 18), 260), i * 120);
            }

            // short cooldown to prevent long-press spam
            setTimeout(() => gameState.canThrow = true, 450);
        }

        /* -------------------------
           Game loop: time, cooldown decrement & UI
           -------------------------*/
        function startGameLoop() {
            // clear previous loops
            stopAllLoops();

            const id = setInterval(() => {
                if (!gameState.gameRunning) return;
                gameState.timeLeft--;
                // cooldown tick
                for (let k in gameState.cooldowns) { if (gameState.cooldowns[k] > 0) gameState.cooldowns[k]--; }

                // passive skill regen (optional)
                if (gameState.timeLeft % 30 === 0) {
                    if (gameState.skills.cleaner.net < 5) gameState.skills.cleaner.net++;
                    if (gameState.skills.trasher.multiThrow < 5) gameState.skills.trasher.multiThrow++;
                }
                updateUI();
                // check victory by time
                if (gameState.timeLeft <= 0) {
                    if (gameState.cleanerLife > gameState.trasherLife) endGame('cleaner'); else if (gameState.trasherLife > gameState.cleanerLife) endGame('trasher'); else endGame('tie');
                }
            }, 1000);
            gameState.loops.push(id);

            startMovementLoop();
        }

        function stopAllLoops() {
            while (gameState.loops.length) clearInterval(gameState.loops.pop());
        }

        /* -------------------------
           End/restart
           -------------------------*/
        function endGame(winner) {
            gameState.gameRunning = false;
            const over = $('gameOver');
            const title = $('gameOverTitle');
            const msg = $('gameOverMessage');
            if (winner === 'cleaner') { title.textContent = 'Ocean Cleaner Wins!'; msg.textContent = `Cleaner life ${gameState.cleanerLife} vs Trasher ${gameState.trasherLife}`; }
            else if (winner === 'trasher') { title.textContent = 'Ocean Trasher Wins!'; msg.textContent = `Trasher life ${gameState.trasherLife} vs Cleaner ${gameState.cleanerLife}`; }
            else { title.textContent = "It's a Tie!"; msg.textContent = `Both ${gameState.cleanerLife}`; }
            over.style.display = 'block';
        }

        function restartGame() {
            // clear loops & intervals
            stopAllLoops();
            // remove dynamic elements
            document.querySelectorAll('.trash-img, .claw-img').forEach(n => n.remove());
            // clear arrays & claw
            gameState.trashList.forEach(t => { if (t.sinkId) clearInterval(t.sinkId); });
            gameState.trashList = [];
            forceRemoveClaw();

            // reset state
            gameState.timeLeft = 300;
            gameState.cleanerLife = 10;
            gameState.trasherLife = 10;
            gameState.cleanerPos = 200;
            gameState.trasherPos = 600;
            gameState.skills = { cleaner: { net: 3, bigClaw: 2, fastClaw: 2 }, trasher: { multiThrow: 3, dynamite: 2, fastThrow: 2 } };
            for (let k in gameState.cooldowns) gameState.cooldowns[k] = 0;
            gameState.effects = { cleanerFast: false, bigClawActive: false, trasherFast: false };
            gameState.canThrow = true;
            gameState.gameRunning = true;
            $('gameOver').style.display = 'none';
            setBoatPositions();
            updateUI();
            startGameLoop();
        }

        /* -------------------------
           Event wiring
           -------------------------*/
        window.addEventListener('keydown', (e) => {
            if (!gameState.gameRunning) return;
            // prevent long-press spam: only handle if first keydown (no repeated)
            if (e.repeat) return;
            // movement hold
            held[e.key] = true;

            switch (e.key) {
                case 'a': case 'A': break;
                case 'd': case 'D': break;
                case 'ArrowLeft': case '4': break;
                case 'ArrowRight': case '6': break;
                case 's': case 'S':
                    if (gameState.claw) {
                        recallClaw(); // If claw exists, recall it
                    } else {
                        dropClaw(); // If not, drop it
                    }
                    break;

                case '5': throwTrash(); break;               // single throw per press
                case 'ArrowDown': throwTrash(); break;               // single throw per press
                case '7': useMultiThrow(); break;
                case '8': useDynamite(); break;
                case '9': useFastThrow(); break;
                case 'q': case 'Q': useNet(); break;
                case 'w': case 'W': useBigClaw(); break;
                case 'e': case 'E': useFastClaw(); break;
            }
        });
        window.addEventListener('keyup', (e) => {
            held[e.key] = false;
        });

        /* button clicks */
        $('cleanerLeft').addEventListener('click', () => { gameState.cleanerPos = clamp(gameState.cleanerPos - 40, 0, window.innerWidth - 120); setBoatPositions(); });
        $('cleanerRight').addEventListener('click', () => { gameState.cleanerPos = clamp(gameState.cleanerPos + 40, 0, window.innerWidth - 120); setBoatPositions(); });
        $('trasherLeft').addEventListener('click', () => { gameState.trasherPos = clamp(gameState.trasherPos - 40, 0, window.innerWidth - 120); setBoatPositions(); });
        $('trasherRight').addEventListener('click', () => { gameState.trasherPos = clamp(gameState.trasherPos + 40, 0, window.innerWidth - 120); setBoatPositions(); });

        $('cleanerDrop').addEventListener('click', dropClaw);
        $('recallClaw').addEventListener('click', recallClaw);
        $('trasherThrow').addEventListener('click', () => { throwTrash(); });

        $('netSkill').addEventListener('click', useNet);
        $('bigClawSkill').addEventListener('click', useBigClaw);
        $('fastClawSkill').addEventListener('click', useFastClaw);
        $('multiThrowSkill').addEventListener('click', useMultiThrow);
        $('dynamiteSkill').addEventListener('click', useDynamite);
        $('fastThrowSkill').addEventListener('click', useFastThrow);

        $('restartBtn').addEventListener('click', restartGame);

        /* Start button wiring: show overlay until Start pressed */
        const introOverlay = $('introOverlay');
        const startBtn = $('startGameBtn');

        function beginFromIntro() {
            // hide overlay and start
            if (introOverlay) introOverlay.style.display = 'none';
            // ensure state allows game
            gameState.gameRunning = true;
            setBoatPositions();
            updateUI();
            startGameLoop();
        }

        if (startBtn) startBtn.addEventListener('click', beginFromIntro);
        // allow keyboard: Space or Enter to begin
        window.addEventListener('keydown', (ev) => {
            if (!introOverlay || introOverlay.style.display === 'none') return;
            if (ev.key === ' ' || ev.key === 'Spacebar' || ev.key === 'Enter') {
                ev.preventDefault();
                beginFromIntro();
            }
        });

        /* init - prepare UI but do not auto-start; user must press Start */
        setBoatPositions();
        updateUI();


    </script>
</body>

</html>