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
    <link rel="stylesheet" href="artgame.css">
    <script src="artgame.js"></script>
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
