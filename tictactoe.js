document.addEventListener('DOMContentLoaded', () => {
            const board = document.getElementById('board');
            const cells = document.querySelectorAll('.cell');
            const messageElement = document.getElementById('message');
            const trophyElement = document.getElementById('trophy');
            const resetRoundBtn = document.getElementById('reset-round');
            const resetGameBtn = document.getElementById('reset-game');
            const scoreXElement = document.getElementById('score-x');
            const scoreOElement = document.getElementById('score-o');
            const player1Element = document.querySelector('.player-1');
            const player2Element = document.querySelector('.player-2');

            let boardState = ['', '', '', '', '', '', '', '', ''];
            let currentPlayer = 'X';
            let gameActive = true;
            let scores = { X: 0, O: 0 };

            const winningCombinations = [
                [0, 1, 2], [3, 4, 5], [6, 7, 8], // rows
                [0, 3, 6], [1, 4, 7], [2, 5, 8], // columns
                [0, 4, 8], [2, 4, 6]             // diagonals
            ];

            // Initialize the game
            initGame();

            function initGame() {
                boardState = ['', '', '', '', '', '', '', '', ''];
                currentPlayer = 'X';
                gameActive = true;
                
                updatePlayerTurn();
                clearBoard();
                hideMessage();
            }

            function clearBoard() {
                cells.forEach(cell => {
                    cell.classList.remove('x', 'o', 'win');
                });
            }

            function updatePlayerTurn() {
                if (currentPlayer === 'X') {
                    player1Element.classList.add('active');
                    player2Element.classList.remove('active');
                } else {
                    player1Element.classList.remove('active');
                    player2Element.classList.add('active');
                }
            }

            function handleCellClick(e) {
                const clickedCell = e.target;
                const clickedCellIndex = parseInt(clickedCell.getAttribute('data-index'));

                if (boardState[clickedCellIndex] !== '' || !gameActive) {
                    return;
                }

                // Update board state and UI
                boardState[clickedCellIndex] = currentPlayer;
                clickedCell.classList.add(currentPlayer.toLowerCase());

                // Check for win or draw
                if (checkWin()) {
                    endGame(false);
                } else if (checkDraw()) {
                    endGame(true);
                } else {
                    // Switch player
                    currentPlayer = currentPlayer === 'X' ? 'O' : 'X';
                    updatePlayerTurn();
                }
            }

            function checkWin() {
                return winningCombinations.some(combination => {
                    return combination.every(index => {
                        return boardState[index] === currentPlayer;
                    });
                });
            }

            function checkDraw() {
                return boardState.every(cell => cell !== '');
            }

            function endGame(draw) {
                gameActive = false;

                if (draw) {
                    showMessage("It's a tie! Play again to learn more!");
                } else {
                    showMessage(`Team ${currentPlayer === 'X' ? 'Krishna' : 'Arjuna'} wins! Great job!`);
                    trophyElement.style.display = 'block';
                    
                    // Update scores
                    scores[currentPlayer]++;
                    updateScores();
                    
                    // Highlight winning cells
                    highlightWinningCells();
                }
            }

            function highlightWinningCells() {
                const winningCombo = winningCombinations.find(combination => {
                    return combination.every(index => {
                        return boardState[index] === currentPlayer;
                    });
                });

                if (winningCombo) {
                    winningCombo.forEach(index => {
                        cells[index].classList.add('win');
                    });
                }
            }

            function updateScores() {
                scoreXElement.textContent = scores['X'];
                scoreOElement.textContent = scores['O'];
            }

            function showMessage(msg) {
                messageElement.textContent = msg;
                messageElement.classList.add('show');
            }

            function hideMessage() {
                messageElement.classList.remove('show');
                trophyElement.style.display = 'none';
            }

            function resetRound() {
                initGame();
            }

            function resetGame() {
                scores = { X: 0, O: 0 };
                updateScores();
                initGame();
            }

            // Event listeners
            cells.forEach(cell => {
                cell.addEventListener('click', handleCellClick);
            });

            resetRoundBtn.addEventListener('click', resetRound);
            resetGameBtn.addEventListener('click', resetGame);
});