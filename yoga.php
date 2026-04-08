<?php
session_start();

// Restart game
if (isset($_GET['restart'])) {
    $_SESSION['score'] = 0;
    $_SESSION['total_attempts'] = 0;
    header("Location: ?");
    exit();
}

// Finish game 
if (isset($_GET['finish'])) {
    $final_score = $_SESSION['score'];
    session_destroy();
    header("Location: ?finished=1&score=".$final_score);
    exit();
}

if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
    $_SESSION['total_attempts'] = 0;
}

// Yoga poses
$yogaPoses = [
    [
        'name' => 'Tree Pose',
        'image' => 'img/1004.jpg',
        'description' => 'Stand tall and balance on one leg, placing the other foot on your inner thigh or calf.'
    ],
    [
        'name' => 'Warrior Pose',
        'image' => 'img/1002.jpg',
        'description' => 'Stand with legs wide apart, bend one knee, and stretch your arms out to the sides.'
    ],
    [
        'name' => 'Child\'s Pose',
        'image' => 'img/1003.jpg',
        'description' => 'Kneel on the floor, sit back on your heels, and stretch your arms forward on the ground.'
    ],
    [
        'name' => 'Cobra Pose',
        'image' => 'img/1001.jpg',
        'description' => 'Lie on your stomach, place your hands under your shoulders, and lift your chest while keeping your hips on the ground.'
    ],
    [
        'name' => 'Downward Dog',
        'image' => 'img/1000.jpg',
        'description' => 'Start on your hands and knees, lift your hips up and back, forming an inverted V shape.'
    ]
];

$randomPose = $yogaPoses[array_rand($yogaPoses)];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guess'])) {
    $_SESSION['total_attempts']++;
    $selectedPose = trim($_POST['guess']);
    $isCorrect = (strcasecmp($selectedPose, $randomPose['name']) === 0);
    
    if ($isCorrect) {
        $_SESSION['score']++;
        $feedback = "Great job! That's correct!";
        $feedbackClass = "correct";
    } else {
        $feedback = "Oops! It was the {$randomPose['name']}. " . $randomPose['description'];
        $feedbackClass = "incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoga Adventure - Learn Poses with Krishna</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="yoga.css">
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
            <h1>🧘 Yoga Adventure</h1>
            <div class="score-container">
                <div>Score: <?= $_SESSION['score'] ?></div>
                <div>Attempts: <?= $_SESSION['total_attempts'] ?></div>
            </div>
        </header>
        
        <main class="game-container">
            <h2 class="question">What pose is this?</h2>
            <img src="<?= $randomPose['image'] ?>" alt="<?= $randomPose['name'] ?>" class="item-image">
            <p><?= $randomPose['description'] ?></p>
            
            <form method="post">
                <div class="options">
                    <input type="text" name="guess" class="guess-input" placeholder="Enter the pose name" required>
                    <button type="submit" class="submit-btn">Guess Pose</button>
                </div>
            </form>
            
            <?php if (isset($feedback)): ?>
                <div class="feedback <?= $feedbackClass ?>">
                    <?= $feedback ?>
                </div>
            <?php endif; ?>
        </main>
    <?php endif; ?>
</body>
</html>