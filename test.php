<?php
// test.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>I Love You Jarin</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background: radial-gradient(circle at top left, #ffafbd, #ffc3a0, #fbc2eb, #a6c1ee);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1, h2 {
            text-align: center;
            margin: 0.3em 0;
        }

        h1 {
            font-size: 4em;
            background: linear-gradient(90deg, #ff4d4d, #ffcc00, #33cc33, #3399ff, #cc33ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: glow 2s ease-in-out infinite;
        }

        h2 {
            font-size: 2.5em;
            color: white;
            text-shadow: 0 0 10px #ff99cc, 0 0 20px #ff66cc;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes glow {
            0%, 100% {
                text-shadow: 0 0 10px #fff, 0 0 20px #ff99cc, 0 0 30px #ff66cc;
            }
            50% {
                text-shadow: 0 0 20px #fff, 0 0 40px #ff66cc, 0 0 60px #ff33aa;
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.9;
            }
        }

        .icon {
            position: absolute;
            font-size: 2em;
            animation: float 6s linear infinite;
            pointer-events: none;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .controls {
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            margin: 5px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background: #ff66cc;
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: background 0.3s;
        }

        button:hover {
            background: #ff3399;
        }
    </style>
</head>
<body>

<h1>I love you Jarin 💖</h1>
<h2>I wanna marry you 💍</h2>

<div class="controls">
    <button onclick="playMusic()">▶ Play</button>
    <button onclick="pauseMusic()">⏸ Pause</button>
    <button onclick="stopMusic()">⏹ Stop</button>
</div>

<!-- Floating love icons -->
<script>
    const icons = ['💗', '💞', '💓', '💖', '💕', '💘', '💍'];

    function createLoveIcon() {
        const icon = document.createElement('div');
        icon.classList.add('icon');
        icon.innerText = icons[Math.floor(Math.random() * icons.length)];
        icon.style.left = Math.random() * 100 + 'vw';
        icon.style.fontSize = (Math.random() * 1.5 + 1.5) + 'em';
        icon.style.animationDuration = (3 + Math.random() * 4) + 's';
        document.body.appendChild(icon);
        setTimeout(() => icon.remove(), 7000);
    }

    setInterval(createLoveIcon, 300);
</script>

<!-- Music player -->
<audio id="bgMusic" loop>
    <source src="music.mp3" type="audio/mpeg">
    Your browser does not support the audio element.
</audio>

<script>
    const music = document.getElementById('bgMusic');

    function playMusic() {
        music.play();
    }

    function pauseMusic() {
        music.pause();
    }

    function stopMusic() {
        music.pause();
        music.currentTime = 0;
    }
</script>

</body>
</html>
