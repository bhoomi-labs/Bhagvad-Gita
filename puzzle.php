<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bhagavad Gita Puzzle Game for Kids</title>
    <link rel="stylesheet" href="puzzle.css">
</head>
<body>
    <div class="container">
        <h1>🌟 Bhagavad Gita Picture Matching Challenge 🌟</h1>
        <p class="intro">Match each question about Lord Krishna's teachings with the correct picture! Simply drag the questions to their matching images. Score 10/10 to win!</p>
        
        <div class="game-board" id="gameBoard">
            </div>
        
        <div class="controls">
            <button id="checkAnswers">Check Answers</button>
            <button id="showCorrect">Show Correct Answers</button>
        </div>
        
        <div class="score-display">
            Score: <span id="score">0</span>/10
        </div>
    </div>
    
    <div class="modal" id="feedbackModal">
        <div class="modal-content">
            <h2 id="feedbackTitle">Feedback</h2>
            <p id="feedbackMessage">Your answer is correct!</p>
            <button id="closeModal">OK</button>
        </div>
    </div>
    
    <script src = "puzzle.js">
    </script>
</body>
</html>