<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids' Krishna Game - Learn Gita Values</title>
    <link rel="stylesheet" href="tictactoe.css">
    <script src="tictactoe.js"></script>
</head>
<body>
    <div class="header">
        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/85c8e437-e78c-4881-8475-0cda00794b1a.png" alt="Bhagavad Gita themed Tic Tac Toe with Krishna and Arjuna imagery" />
        <h1>Krishna's Tic Tac Toe Edition</h1>
        <p class="subtitle">Play with Mind</p>
    </div>

    <div class="game-container">
        <div class="player-info">
            <div class="player player-1 active">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/40ecc2d6-1110-46c0-8be6-c169df503345.png" alt="Icon representing Lord Krishna" class="player-icon" />
                <span class="player-name">Team Krishna</span>
                <span class="player-score" id="score-x">0</span>
            </div>
            <div class="player player-2">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f9b049da-f764-443d-935d-281cda520067.png" alt="Icon representing Arjuna the warrior" class="player-icon" />
                <span class="player-name">Team Arjuna</span>
                <span class="player-score" id="score-o">0</span>
            </div>
        </div>

        <div class="board" id="board">
            <div class="cell" data-index="0"></div>
            <div class="cell" data-index="1"></div>
            <div class="cell" data-index="2"></div>
            <div class="cell" data-index="3"></div>
            <div class="cell" data-index="4"></div>
            <div class="cell" data-index="5"></div>
            <div class="cell" data-index="6"></div>
            <div class="cell" data-index="7"></div>
            <div class="cell" data-index="8"></div>
        </div>

        <div class="message" id="message"></div>
        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b5a31152-3f07-4d01-8224-a1d0ace74108.png" alt="Divine blessing representing spiritual victory" class="trophy" id="trophy" />

        <div class="controls">
            <button id="reset-round">Play Again</button>
            <button class="reset" id="reset-game">New Game</button>
        </div>
    </div>

  
</body>
</html>