<?php
// Start session to track score
session_start();

// Restart game if requested
if (isset($_GET['restart'])) {
    $_SESSION['score'] = 0;
    $_SESSION['total_attempts'] = 0;
    header("Location: ?");
    exit();
}

// Finish game if requested
if (isset($_GET['finish'])) {
    $final_score = $_SESSION['score'];
    session_destroy();
    header("Location: ?finished=1&score=".$final_score);
    exit();
}

// Initialize score if not set
if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
    $_SESSION['total_attempts'] = 0;
}

// Color database with AI-generated image descriptions
$colorGame = [
    [
        'color' => 'Red',
        'hex' => '#FF5252',
        'items' => [
            ['alt' => 'Cute red apple with water droplets and green leaf on white background'],
            ['alt' => 'Happy ladybug with black spots on red background'],
            ['alt' => 'Juicy red strawberry with green leaves']
        ]
    ],
    [
        'color' => 'Blue',
        'hex' => '#4285F4',
        'items' => [
            ['alt' => 'Smiling blue whale jumping in ocean waves'],
            ['alt' => 'Bright blue balloon floating in the sky'],
            ['alt' => 'Blueberries in a wooden basket']
        ]
    ],
    [
        'color' => 'Yellow',
        'hex' => '#FFD600',
        'items' => [
            ['alt' => 'Happy sun with sunglasses shining brightly'],
            ['alt' => 'Juicy sliced lemon on yellow background'],
            ['alt' => 'Baby duck swimming in a pond']
        ]
    ],
    [
        'color' => 'Green',
        'hex' => '#0F9D58',
        'items' => [
            ['alt' => 'Cartoon frog sitting on a lily pad'],
            ['alt' => 'Fresh green pear on wooden table'],
            ['alt' => 'Bright green cactus in desert']
        ]
    ],
    [
        'color' => 'Purple',
        'hex' => '#9C27B0',
        'items' => [
            ['alt' => 'Grape jelly sandwich on purple plate'],
            ['alt' => 'Magical purple unicorn with rainbow mane'],
            ['alt' => 'Violet flowers in a garden']
        ]
    ]
];

// Select random color for current round
$randomColor = $colorGame[array_rand($colorGame)];
$randomItem = $randomColor['items'][array_rand($randomColor['items'])];
$distractors = array_filter($colorGame, fn($c) => $c['color'] !== $randomColor['color']);
shuffle($distractors);
$options = array_merge([$randomColor], array_slice($distractors, 0, 2));
shuffle($options);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guess'])) {
    $_SESSION['total_attempts']++;
    $selectedColor = $_POST['guess'];
    $isCorrect = ($selectedColor === $randomColor['color']);
    
    if ($isCorrect) {
        $_SESSION['score']++;
        $feedback = "Great job! That's correct!";
        $feedbackClass = "correct";
    } else {
        $feedback = "Almost! It was the {$randomColor['color']} {$randomItem['alt']}";
        $feedbackClass = "incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Safari - Fun Learning Game for Kids</title>
    <style>
        :root {
            --primary: #FFC107;
            --secondary: #2196F3;
            --success: #4CAF50;
            --danger: #F44336;
        }
        
        * {
            box-sizing: border-box;
            font-family: 'Comic Sans MS', cursive, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        header {
            text-align: center;
            margin-bottom: 10px; 
            width: 100%;
            max-width: 600px; 
        }
        
        h1 {
            color: var(--secondary);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            font-size: 2rem; 
            margin-bottom: 5px; 
        }
        
        .game-controls {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 600px; 
            margin-bottom: 10px; 
            flex-wrap: wrap; 
      }
        
        .control-btn {
            padding: 8px 15px; 
            border-radius: 50px;
            border: none;
            font-size: 0.9rem; 
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            margin: 5px; 
        }
        
        .restart-btn {
            background: #FF9800;
            color: white;
        }
        
        .finish-btn {
            background: #E91E63;
            color: white;
        }
        
        .score-container {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 10px; 
            background: white;
            padding: 10px; 
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .stars {
            display: flex;
            gap: 3px; 
        }
        
        .star {
            color: gold;
            font-size: 1.2rem; 
            text-shadow: 0 0 2px #000;
        }
        
        .game-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            padding: 20px; 
            width: 100%;
            max-width: 600px; 
            text-align: center;
        }
        
        .question {
            font-size: 1.5rem; 
            margin-bottom: 20px; 
            color: #333;
        }
        
        .item-container {
            margin: 20px 0; 
            position: relative;
        }
        
        .item-image {
            width: 220px; 
            height: 220px; 
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 5px solid white;
        }
        
        .options {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px; 
            margin-top: 20px; 
        }
        
        .color-option {
            padding: 10px 20px; 
            border-radius: 50px;
            border: none;
            font-size: 1rem; 
            font-weight: bold;
            color: white;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            min-width: 100px;             text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        
        .color-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }
        
        .feedback {
            margin-top: 20px; 
            padding: 10px; 
            border-radius: 10px;
            font-size: 1.2rem; 
            font-weight: bold;
            animation: fadeIn 0.5s;
        }
        
        .correct {
            background-color: rgba(76, 175, 80, 0.2);
            color: var(--success);
        }
        
        .incorrect {
            background-color: rgba(244, 67, 54, 0.2);
            color: var(--danger);
        }
        
        .next-btn {
            margin-top: 15px; 
            padding: 10px 25px; 
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem; 
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        
        .next-btn:hover {
            background: #1976D2;
            transform: translateY(-2px);
        }
        
        .final-score {
            background: white;
            padding: 20px; 
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            max-width: 400px; 
            margin: 0 auto;
            text-align: center;
            animation: fadeIn 0.5s;
        }
        
        .final-score h2 {
            color: var(--secondary);
            font-size: 1.8rem; 
            margin-bottom: 15px; 
        }
        
        .final-score .score-value {
            font-size: 2.5rem; 
            font-weight: bold;
            color: var(--primary);
            margin: 15px 0; 
        }
        
        .final-score .restart-btn {
            margin-top: 15px; 
            font-size: 1rem; 
            padding: 10px 25px; 
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .celebrate {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 100;
            display: none;
        }
        
        @media (max-width: 600px) {
            .item-image {
                width: 180px; 
                height: 180px; 
            }
            
            .options {
                flex-direction: column;
                align-items: center;
            }
            
            .color-option {
                width: 80%; 
            }
            
            .game-controls {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <?php if (isset($_GET['finished'])): ?>
        <div class="final-score">
            <h2>🎉 Game Finished! 🎉</h2>
            <p>Your final score is:</p>
            <div class="score-value"><?= $_GET['score'] ?></div>
            <a href="?" class="restart-btn">Play Again</a>
        </div>
    <?php else: ?>
        <header>
            <h1>🌈 Color Safari</h1>
            <div class="game-controls">
                <a href="?restart=1" class="control-btn restart-btn">🔄 Restart Game</a>
                <a href="?finish=1" class="control-btn finish-btn">🏁 Finish Game</a>
            </div>
            <div class="score-container">
                <div>Score: <?= $_SESSION['score'] ?></div>
                <div>Attempts: <?= $_SESSION['total_attempts'] ?></div>
                <div class="stars">
                    <?php for ($i = 0; $i < min(5, $_SESSION['score']); $i++): ?>
                        <div class="star">★</div>
                    <?php endfor; ?>
                </div>
            </div>
        </header>
        
        <main class="game-container">
            <h2 class="question">What color is this?</h2>
            
            <div class="item-container">
                <img 
                    src="https://placehold.co/600x600/<?= substr($randomColor['hex'], 1) ?>/FFFFFF?text=+" 
                    alt="<?= $randomItem['alt'] ?>" 
                    class="item-image"
                    onerror="this.src='https://placehold.co/600x600/<?= substr($randomColor['hex'], 1) ?>/FFFFFF?text=Color+Image'">
            </div>
            
            <form method="post">
                <div class="options">
                    <?php foreach ($options as $option): ?>
                        <button 
                            type="submit" 
                            name="guess" 
                            value="<?= $option['color'] ?>" 
                            class="color-option" 
                            style="background: <?= $option['hex'] ?>">
                            <?= $option['color'] ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </form>
            
            <?php if (isset($feedback)): ?>
                <div class="feedback <?= $feedbackClass ?>">
                    <?= $feedback ?>
                    <br>
                    <a href="?" class="next-btn">Next Color</a>
                </div>
                
                <?php if ($isCorrect): ?>
                    <div class="celebrate" id="celebration"></div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const colors = ['#FF5252', '#FFD600', '#0F9D58', '#4285F4', '#9C27B0'];
                            const container = document.getElementById('celebration');
                            container.style.display = 'block';
                            
                            for (let i = 0; i < 50; i++) {
                                setTimeout(() => {
                                    const confetti = document.createElement('div');
                                    confetti.style.position = 'absolute';
                                    confetti.style.left = Math.random() * 100 + 'vw';
                                    confetti.style.top = '-20px';
                                    confetti.style.width = '10px';
                                    confetti.style.height = '10px';
                                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                                    confetti.style.borderRadius = '50%';
                                    confetti.style.animation = 'fall linear ' + (Math.random() * 3 + 2) + 's forwards';
                                    container.appendChild(confetti);
                                    
                                    setTimeout(() => {
                                        confetti.remove();
                                    }, 3000);
                                }, i * 100);
                            }
                        });
                    </script>
                    <style>
                        @keyframes fall {
                            to {
                                transform: translateY(100vh) rotate(360deg);
                                opacity: 0;
                            }
                        }
                    </style>
                <?php endif; ?>
            <?php endif; ?>
        </main>
    <?php endif; ?>
</body>
</html>
