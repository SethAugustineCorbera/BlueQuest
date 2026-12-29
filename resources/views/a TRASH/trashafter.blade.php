<!doctype html>
<html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Family Photo Reveal</title>
  <script src="/_sdk/element_sdk.js"></script>
  <style>
        body {
            box-sizing: border-box;
            margin: 0;
            padding: 20px;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
        }

        .title {
            font-size: 2.5rem;
            color: #4a5568;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }

        .upload-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .upload-card {
            background: #f7fafc;
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .upload-card:hover {
            border-color: #667eea;
            background: #edf2f7;
        }

        .upload-card.has-image {
            border: 2px solid #48bb78;
            background: #f0fff4;
        }

        .upload-label {
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .upload-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            width: 100%;
        }

        .upload-btn:hover {
            transform: translateY(-2px);
        }

        .preview-img {
            max-width: 100%;
            max-height: 120px;
            border-radius: 10px;
            margin: 10px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .display-section {
            margin: 30px 0;
            display: none;
        }

        .parent-display {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .parent-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 3px solid transparent;
        }

        .parent-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .parent-card.selected {
            border-color: #667eea;
            transform: translateY(-5px);
        }

        .parent-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .parent-label {
            font-weight: bold;
            color: #4a5568;
        }

        .reveal-section {
            margin: 30px 0;
        }

        .reveal-btn {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(255,107,107,0.3);
            margin: 20px 0;
        }

        .reveal-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255,107,107,0.4);
        }

        .reveal-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .child-reveal {
            display: none;
            margin-top: 30px;
            padding: 30px;
            background: linear-gradient(135deg, #ffeaa7, #fab1a0);
            border-radius: 20px;
            animation: slideIn 0.5s ease-out;
        }

        .heart-animation {
            display: none;
            margin: 40px 0;
            position: relative;
            height: 200px;
        }

        .big-heart {
            font-size: 8rem;
            color: #e74c3c;
            animation: heartbeat 1.5s ease-in-out infinite;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
        }

        .floating-hearts {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .floating-heart {
            position: absolute;
            font-size: 2rem;
            color: #ff7675;
            animation: floatUp 3s ease-out infinite;
            opacity: 0;
        }

        .breeding-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 50px;
            margin: 30px 0;
            position: relative;
        }

        .parent-breeding-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #e74c3c;
            animation: pulse 2s ease-in-out infinite;
            box-shadow: 0 0 20px rgba(231, 76, 60, 0.3);
        }

        .breeding-arrow {
            font-size: 3rem;
            color: #e74c3c;
            animation: glow 2s ease-in-out infinite alternate;
        }

        .magic-sparkles {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .sparkle {
            position: absolute;
            font-size: 1.5rem;
            animation: sparkle 2s ease-in-out infinite;
            opacity: 0;
        }

        .dna-helix {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            font-size: 2rem;
            animation: rotate 3s linear infinite;
            opacity: 0.7;
        }

        @keyframes heartbeat {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }

        @keyframes floatUp {
            0% {
                opacity: 1;
                transform: translateY(0) rotate(0deg);
            }
            100% {
                opacity: 0;
                transform: translateY(-200px) rotate(360deg);
            }
        }

        @keyframes pulse {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 0 0 20px rgba(231, 76, 60, 0.3);
            }
            50% { 
                transform: scale(1.05);
                box-shadow: 0 0 30px rgba(231, 76, 60, 0.6);
            }
        }

        @keyframes glow {
            0% { 
                color: #e74c3c;
                text-shadow: 0 0 10px rgba(231, 76, 60, 0.5);
            }
            100% { 
                color: #ff7675;
                text-shadow: 0 0 20px rgba(231, 76, 60, 0.8);
            }
        }

        @keyframes sparkle {
            0%, 100% { 
                opacity: 0;
                transform: scale(0) rotate(0deg);
            }
            50% { 
                opacity: 1;
                transform: scale(1) rotate(180deg);
            }
        }

        @keyframes rotate {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .breeding-sequence {
            display: none;
        }

        .sequence-step {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease-out;
        }

        .sequence-step.active {
            opacity: 1;
            transform: translateY(0);
        }

        .child-img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        .reveal-text {
            font-size: 1.5rem;
            color: #2d3436;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .family-connection {
            font-size: 1.1rem;
            color: #636e72;
            margin-bottom: 20px;
        }

        .reset-btn {
            background: #74b9ff;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .reset-btn:hover {
            background: #0984e3;
            transform: translateY(-2px);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            
            .title {
                font-size: 2rem;
            }
            
            .parent-display {
                gap: 15px;
            }
            
            .parent-img {
                width: 120px;
                height: 120px;
            }
            
            .child-img {
                width: 150px;
                height: 150px;
            }
        }
    </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
 </head>
 <body>
  <div class="container">
   <h1 class="title" id="mainTitle">Family Photo Reveal</h1>
   <p class="subtitle" id="subtitleText">Upload parent photos and child photo, then guess the connection!</p>
   <div class="upload-section">
    <div class="upload-card" id="parent1Card">
     <div class="upload-label">
      Parent 1
     </div><input type="file" id="parent1Input" accept="image/*" style="display: none;"> <button class="upload-btn" onclick="document.getElementById('parent1Input').click()"> 📷 Upload Photo </button>
     <div id="parent1Preview"></div>
    </div>
    <div class="upload-card" id="parent2Card">
     <div class="upload-label">
      Parent 2
     </div><input type="file" id="parent2Input" accept="image/*" style="display: none;"> <button class="upload-btn" onclick="document.getElementById('parent2Input').click()"> 📷 Upload Photo </button>
     <div id="parent2Preview"></div>
    </div>
    <div class="upload-card" id="childCard">
     <div class="upload-label">
      Child
     </div><input type="file" id="childInput" accept="image/*" style="display: none;"> <button class="upload-btn" onclick="document.getElementById('childInput').click()"> 👶 Upload Photo </button>
     <div id="childPreview"></div>
    </div>
   </div>
   <div class="display-section" id="displaySection">
    <h3>Choose which parent to feature:</h3>
    <div class="parent-display">
     <div class="parent-card" id="parent1Display" onclick="selectParent(1)"><img id="parent1DisplayImg" class="parent-img" alt="Parent 1">
      <div class="parent-label">
       Parent 1
      </div>
     </div>
     <div class="parent-card" id="parent2Display" onclick="selectParent(2)"><img id="parent2DisplayImg" class="parent-img" alt="Parent 2">
      <div class="parent-label">
       Parent 2
      </div>
     </div>
    </div>
    <div class="reveal-section"><button class="reveal-btn" id="revealBtn" onclick="startBreedingSequence()" disabled> <span id="revealButtonText">🎉 Reveal the Family Connection!</span> </button>
    </div>
    <div class="breeding-sequence" id="breedingSequence">
     <div class="sequence-step" id="step1">
      <h3>✨ Creating Family Magic ✨</h3>
      <div class="breeding-container"><img id="breedingParent1" class="parent-breeding-img" alt="Parent 1">
       <div class="breeding-arrow">
        💕
       </div><img id="breedingParent2" class="parent-breeding-img" alt="Parent 2">
       <div class="magic-sparkles" id="sparkles"></div>
       <div class="dna-helix">
        🧬
       </div>
      </div>
     </div>
     <div class="sequence-step" id="step2">
      <div class="heart-animation" id="heartAnimation">
       <div class="big-heart">
        ❤️
       </div>
       <div class="floating-hearts" id="floatingHearts"></div>
      </div>
     </div>
     <div class="sequence-step" id="step3">
      <div class="reveal-text">
       🎉 And here's their beautiful child! 👶
      </div><img id="childDisplayImg" class="child-img" alt="Child">
      <div class="family-connection" id="familyConnection">
       Love creates the most beautiful families! 💕
      </div><button class="reset-btn" onclick="resetAll()">Start Over</button>
     </div>
    </div>
    <div class="child-reveal" id="childReveal" style="display: none;">
     <div class="reveal-text">
      Meet their child! 👶
     </div><img id="childDisplayImgOld" class="child-img" alt="Child">
     <div class="family-connection" id="familyConnectionOld">
      Beautiful family resemblance! 💕
     </div><button class="reset-btn" onclick="resetAll()">Start Over</button>
    </div>
   </div>
  </div>
  <script>
        const defaultConfig = {
            main_title: "Family Photo Reveal",
            subtitle_text: "Upload parent photos and child photo, then guess the connection!",
            reveal_button_text: "🎉 Reveal the Family Connection!"
        };

        let uploadedPhotos = {
            parent1: null,
            parent2: null,
            child: null
        };
        
        let selectedParent = null;

        // Element SDK initialization
        if (window.elementSdk) {
            window.elementSdk.init({
                defaultConfig: defaultConfig,
                onConfigChange: async (config) => {
                    document.getElementById('mainTitle').textContent = config.main_title || defaultConfig.main_title;
                    document.getElementById('subtitleText').textContent = config.subtitle_text || defaultConfig.subtitle_text;
                    document.getElementById('revealButtonText').textContent = config.reveal_button_text || defaultConfig.reveal_button_text;
                },
                mapToCapabilities: (config) => ({
                    recolorables: [],
                    borderables: [],
                    fontEditable: undefined,
                    fontSizeable: undefined
                }),
                mapToEditPanelValues: (config) => new Map([
                    ["main_title", config.main_title || defaultConfig.main_title],
                    ["subtitle_text", config.subtitle_text || defaultConfig.subtitle_text],
                    ["reveal_button_text", config.reveal_button_text || defaultConfig.reveal_button_text]
                ])
            });
        }

        // Setup file input handlers
        document.getElementById('parent1Input').addEventListener('change', (e) => handleFileUpload(e, 'parent1'));
        document.getElementById('parent2Input').addEventListener('change', (e) => handleFileUpload(e, 'parent2'));
        document.getElementById('childInput').addEventListener('change', (e) => handleFileUpload(e, 'child'));

        function handleFileUpload(event, type) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadedPhotos[type] = e.target.result;
                    
                    // Show preview
                    const preview = document.getElementById(type + 'Preview');
                    preview.innerHTML = `<img src="${e.target.result}" class="preview-img" alt="${type}">`;
                    
                    // Mark card as having image
                    document.getElementById(type + 'Card').classList.add('has-image');
                    
                    // Update display section if all photos uploaded
                    updateDisplaySection();
                };
                reader.readAsDataURL(file);
            }
        }

        function updateDisplaySection() {
            if (uploadedPhotos.parent1 && uploadedPhotos.parent2 && uploadedPhotos.child) {
                document.getElementById('parent1DisplayImg').src = uploadedPhotos.parent1;
                document.getElementById('parent2DisplayImg').src = uploadedPhotos.parent2;
                document.getElementById('childDisplayImg').src = uploadedPhotos.child;
                document.getElementById('displaySection').style.display = 'block';
            }
        }

        function selectParent(parentNum) {
            // Remove previous selection
            document.querySelectorAll('.parent-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selection to clicked parent
            document.getElementById('parent' + parentNum + 'Display').classList.add('selected');
            selectedParent = parentNum;
            
            // Enable reveal button
            document.getElementById('revealBtn').disabled = false;
        }

        function startBreedingSequence() {
            if (!selectedParent) return;
            
            // Hide upload section and parent selection
            document.querySelector('.upload-section').style.display = 'none';
            document.querySelector('.parent-display').style.display = 'none';
            document.getElementById('revealBtn').style.display = 'none';
            
            // Set up breeding images
            document.getElementById('breedingParent1').src = uploadedPhotos.parent1;
            document.getElementById('breedingParent2').src = uploadedPhotos.parent2;
            document.getElementById('childDisplayImg').src = uploadedPhotos.child;
            
            // Show breeding sequence
            document.getElementById('breedingSequence').style.display = 'block';
            
            // Start the animation sequence
            setTimeout(() => {
                document.getElementById('step1').classList.add('active');
                createSparkles();
            }, 500);
            
            setTimeout(() => {
                document.getElementById('step2').classList.add('active');
                document.getElementById('heartAnimation').style.display = 'block';
                createFloatingHearts();
            }, 2500);
            
            setTimeout(() => {
                document.getElementById('step3').classList.add('active');
                const selectedParentName = selectedParent === 1 ? 'Parent 1' : 'Parent 2';
                document.getElementById('familyConnection').textContent = 
                    `From ${selectedParentName}'s love comes this beautiful child! 💕`;
            }, 5000);
            
            // Scroll to sequence
            setTimeout(() => {
                document.getElementById('breedingSequence').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }, 1000);
        }

        function createSparkles() {
            const sparklesContainer = document.getElementById('sparkles');
            const sparkleEmojis = ['✨', '⭐', '💫', '🌟', '💖'];
            
            for (let i = 0; i < 15; i++) {
                setTimeout(() => {
                    const sparkle = document.createElement('div');
                    sparkle.className = 'sparkle';
                    sparkle.textContent = sparkleEmojis[Math.floor(Math.random() * sparkleEmojis.length)];
                    sparkle.style.left = Math.random() * 100 + '%';
                    sparkle.style.top = Math.random() * 100 + '%';
                    sparkle.style.animationDelay = Math.random() * 2 + 's';
                    sparklesContainer.appendChild(sparkle);
                    
                    setTimeout(() => {
                        if (sparkle.parentNode) {
                            sparkle.parentNode.removeChild(sparkle);
                        }
                    }, 3000);
                }, i * 200);
            }
        }

        function createFloatingHearts() {
            const heartsContainer = document.getElementById('floatingHearts');
            const heartEmojis = ['💕', '💖', '💗', '💘', '💝'];
            
            for (let i = 0; i < 20; i++) {
                setTimeout(() => {
                    const heart = document.createElement('div');
                    heart.className = 'floating-heart';
                    heart.textContent = heartEmojis[Math.floor(Math.random() * heartEmojis.length)];
                    heart.style.left = Math.random() * 100 + '%';
                    heart.style.animationDelay = Math.random() * 3 + 's';
                    heartsContainer.appendChild(heart);
                    
                    setTimeout(() => {
                        if (heart.parentNode) {
                            heart.parentNode.removeChild(heart);
                        }
                    }, 4000);
                }, i * 150);
            }
        }

        function revealChild() {
            if (!selectedParent) return;
            
            const selectedParentName = selectedParent === 1 ? 'Parent 1' : 'Parent 2';
            document.getElementById('familyConnectionOld').textContent = 
                `This is ${selectedParentName}'s child! Can you see the family resemblance? 💕`;
            
            document.getElementById('childReveal').style.display = 'block';
            document.getElementById('revealBtn').style.display = 'none';
            
            // Scroll to reveal
            document.getElementById('childReveal').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }

        function resetAll() {
            // Reset all data
            uploadedPhotos = { parent1: null, parent2: null, child: null };
            selectedParent = null;
            
            // Clear previews
            document.getElementById('parent1Preview').innerHTML = '';
            document.getElementById('parent2Preview').innerHTML = '';
            document.getElementById('childPreview').innerHTML = '';
            
            // Remove has-image classes
            document.querySelectorAll('.upload-card').forEach(card => {
                card.classList.remove('has-image');
            });
            
            // Clear file inputs
            document.getElementById('parent1Input').value = '';
            document.getElementById('parent2Input').value = '';
            document.getElementById('childInput').value = '';
            
            // Show upload section and hide others
            document.querySelector('.upload-section').style.display = 'grid';
            document.getElementById('displaySection').style.display = 'none';
            document.getElementById('childReveal').style.display = 'none';
            document.getElementById('breedingSequence').style.display = 'none';
            document.getElementById('revealBtn').style.display = 'inline-block';
            document.getElementById('revealBtn').disabled = true;
            
            // Reset sequence steps
            document.querySelectorAll('.sequence-step').forEach(step => {
                step.classList.remove('active');
            });
            document.getElementById('heartAnimation').style.display = 'none';
            
            // Clear animation containers
            document.getElementById('sparkles').innerHTML = '';
            document.getElementById('floatingHearts').innerHTML = '';
            
            // Remove selections
            document.querySelectorAll('.parent-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9942dda5126de2e4',t:'MTc2MTQwNzM4Ni4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>