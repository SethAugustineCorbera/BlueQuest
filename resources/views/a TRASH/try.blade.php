<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Generator</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }

        input,
        #input-container>div {
            margin-top: 15px;
        }

        input[type="text"],
        textarea,
        button {
            padding: 10px;
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        textarea {
            width: 300px;
        }

        img,
        canvas {
            margin-top: 20px;
            width: 250px;
            height: 250px;
            border: 1px solid #ccc;
        }

        #qrCode:not(.has-content) {
            display: none;
        }
    </style>
</head>

<body>
    <h2>QR Code Generator</h2>

    <div>
        <label><input type="radio" name="qrType" value="url" checked onchange="toggleInput()"> Website URL</label>
        <label><input type="radio" name="qrType" value="text" onchange="toggleInput()"> Text</label>
        <label><input type="radio" name="qrType" value="image" onchange="toggleInput()"> Image</label>
    </div>

    <div id="input-container">
        <div id="urlInputContainer">
            <input type="text" id="urlInput" placeholder="https://example.com" size="40">
        </div>
        <div id="textInputContainer" style="display: none;">
            <textarea id="textInput" placeholder="Enter your text here" rows="4"></textarea>
        </div>
        <div id="imageInputContainer" style="display: none;">
            <input type="file" id="imageInput" accept="image/*">
        </div>
    </div>

    <button onclick="generateQrCode()">Generate QR</button>
    <br>
    <canvas id="qrCode"></canvas>
    <p id="status"></p>

    <script>
        function toggleInput() {
            document.getElementById('urlInputContainer').style.display = 'none';
            document.getElementById('textInputContainer').style.display = 'none';
            document.getElementById('imageInputContainer').style.display = 'none';

            const selectedType = document.querySelector('input[name="qrType"]:checked').value;
            document.getElementById(`${selectedType}InputContainer`).style.display = 'block';

            // Clear previous results
            document.getElementById('status').innerHTML = '';
            const qrCanvas = document.getElementById('qrCode');
            const context = qrCanvas.getContext('2d');
            context.clearRect(0, 0, qrCanvas.width, qrCanvas.height);
            qrCanvas.classList.remove('has-content');
        }

        async function generateQrCode() {
            const selectedType = document.querySelector('input[name="qrType"]:checked').value;
            const status = document.getElementById('status');
            const qrCanvas = document.getElementById('qrCode');
            status.innerHTML = '';
            qrCanvas.classList.remove('has-content');

            let valueToEncode = '';

            if (selectedType === 'url') {
                valueToEncode = document.getElementById('urlInput').value;
                if (!valueToEncode) {
                    alert('Please enter a Website URL.');
                    return;
                }
            } else if (selectedType === 'text') {
                valueToEncode = document.getElementById('textInput').value;
                if (!valueToEncode) {
                    alert('Please enter some text.');
                    return;
                }
            } else if (selectedType === 'image') {
                const fileInput = document.getElementById('imageInput');
                if (!fileInput.files[0]) {
                    alert('Please select an image first.');
                    return;
                }

                // 🔑 Replace this with your own free API key from imgbb.com
                const apiKey = '8f451c69e49c2c84265c350cfb32cb4d';
                status.textContent = 'Uploading image...';
                const formData = new FormData();
                formData.append('image', fileInput.files[0]);

                try {
                    const res = await fetch(`https://api.imgbb.com/1/upload?key=${apiKey}`, {
                        method: 'POST',
                        body: formData
                    });
                    const data = await res.json();
                    if (data.success) {
                        valueToEncode = data.data.url;
                        status.innerHTML = `✅ Image uploaded!`;
                    } else {
                        status.textContent = '❌ Upload failed. Please try again.';
                        return;
                    }
                } catch (error) {
                    status.textContent = '❌ Upload failed. Please check your connection.';
                    return;
                }
            }

            if (valueToEncode) {
                qrCanvas.style.display = 'block';
                qrCanvas.classList.add('has-content');
                new QRious({
                    element: qrCanvas,
                    value: valueToEncode,
                    size: 250
                });
                 if (selectedType === 'image') {
                    status.innerHTML = `✅ Image uploaded!<br>Scan the QR to view: <a href="${valueToEncode}" target="_blank">${valueToEncode}</a>`;
                }
            }
        }
    </script>
</body>

</html>