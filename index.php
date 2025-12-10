<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="images/e-solid.svg" type="image/x-icon">
    <title>E-Compendium</title>
    <style>
        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            text-align: center;
            color: #fff;
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-shadow: 0px 0px 10px rgba(255, 255, 255, 0.8);
            z-index: 10;
        }
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 0.8rem;
            color: #ccc;
            background-color: rgba(0, 0, 0, 0.2);
            padding: 5px 0;
            z-index: 10;
        }
    </style>
</head>
<body>
    <div id="particles-js"></div>
    <h1>E-Compendium</h1>

    <div class="Outer-circle">
        <div class="circle-case1"></div>

        <div class="orb-container">
            <div class="circle1" id="calculator">
                <img class="calc" src="images/calc.svg">
            </div>
            <div class="impact1"></div>
            <span class="tooltip">Calculator</span>
        </div>

        <div class="orb-container">
            <div class="circle2">
                <img class="info" src="images/info.svg">
            </div>
            <div class="impact2"></div>
            <span class="tooltip">About us</span>
        </div>

        <div class="orb-container">
            <div class="circle3">
                <img class="module" src="images/module.svg">
            </div>
            <div class="impact3"></div>
            <span class="tooltip">Module</span>
        </div>

        <div class="orb-container">
            <div class="circle4">
                <img class="search" src="images/search.svg">
            </div>
            <div class="impact4"></div>
            <span class="tooltip">Components Search</span>
        </div>
    </div>

    <div class="circle-case2">
        <div class="rotating-ring"></div>
    </div>

    <div class="Inner-Circle">
        <div class="inner-circle1"></div>
        <div class="inner-circle2"></div>
        <div class="inner-circle3"></div>
        <div class="inner-circle4"></div>
        <div class="inner-circle5"></div>
    </div>

    <div class="square"></div>
    <div class="diamond"></div>

    <div class="atom-container">
        <div class="atom one"></div>
        <div class="atom two"></div>
        <div class="atom three"></div>
    </div>

    <footer>
        <p>This page was developed in partial fulfillment to CPET-8L</p>
        <p>Copyright ©2025 BET-CPET-2A. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
    <script>
        particlesJS("particles-js", {
            "particles": {
                "number": { "value": 80 },
                "size": { "value": 2 },
                "move": { "speed": 1 }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/MotionPathPlugin.min.js"></script>
    <script src="main.js"></script>
</body>
</html>
