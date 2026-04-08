// Data for the game
const puzzles = [
    {
        id: '1',
        question: '1. Where did Lord Krishna reveal the Bhagavad Gita to Arjuna?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6775ac84-0a31-4d0f-9cc9-737afe898fb9.png',
        imageAlt: 'Ancient battlefield of Kurukshetra where the Bhagavad Gita was revealed, with chariots and soldiers in the background'
    },
    {
        id: '2',
        question: '2. What color is Lord Krishna traditionally depicted as?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/0e98766c-97e3-45a2-bd22-f4b8e5f813bd.png',
        imageAlt: 'Lord Krishna depicted with dark blue skin, peacock feather crown, and yellow attire'
    },
    {
        id: '3',
        question: '3. What instrument is Lord Krishna most associated with?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/12cc272c-8119-4cb3-8bc6-f4d78a022068.png',
        imageAlt: 'Golden flute played by Lord Krishna with enchanting music notes floating around'
    },
    {
        id: '4',
        question: '4. Which bird is considered Lord Krishna\'s carrier?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a7a4d08e-9136-42fc-af0d-b77f903370d8.png',
        imageAlt: 'Garuda, the divine eagle mount of Lord Vishnu, with golden wings spread'
    },
    {
        id: '5',
        question: '5. What is the name of Krishna\'s divine dance with the gopis?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/76a1e011-4890-4c03-90a8-c6479827ecb8.png',
        imageAlt: 'Krishna and Radha dancing with gopis under moon'
    },
    {
        id: '6',
        question: '6. Which warrior did Krishna serve as charioteer for?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c5c6be4a-5ad4-4edb-8092-4cab1fc43476.png',
        imageAlt: 'Krishna as charioteer driving Arjuna\'s chariot on the Kurukshetra battlefield'
    },
    {
        id: '7',
        question: '7. What is the highest duty according to Krishna in the Gita?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f4e1088f-14e7-4724-9258-16f58546fca3.png',
        imageAlt: 'Path of righteousness symbol'
    },
    {
        id: '8',
        question: '8. Which tree is associated with Krishna\'s childhood?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/dc0377df-9b5c-4818-b971-870a282ebe6a.png',
        imageAlt: 'Kadamba tree with yellow-orange flowers, under which young Krishna played'
    },
    {
        id: '9',
        question: '9. What did Krishna hold up to protect against Indra\'s rains?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a7c0c5cd-c4da-499f-8498-7fccd193e0ee.png',
        imageAlt: 'Krishna as a child lifting Govardhan Hill on his little finger to protect villagers from rain'
    },
    {
        id: '10',
        question: '10. What form did Krishna show to Arjuna in Chapter 11?',
        imageSrc: 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d2c457cf-4808-4e03-a849-2b2f592e0bf6.png',
        imageAlt: 'Krishna\'s Vishvarupa with multiple divine forms'
    }
];

// Store correct matches (question id to image id)
const correctMatches = puzzles.reduce((acc, puzzle) => {
    acc[puzzle.id] = puzzle.id;
    return acc;
}, {});

// Store user answers: maps questionId to imageId currently dropped on it
let userAnswers = {}; // Changed from const to let
let currentDraggedQuestion = null;

// DOM elements
const gameBoard = document.getElementById('gameBoard');
const checkAnswersBtn = document.getElementById('checkAnswers');
const showCorrectBtn = document.getElementById('showCorrect');
const scoreElement = document.getElementById('score');
const feedbackModal = document.getElementById('feedbackModal');
const feedbackTitle = document.getElementById('feedbackTitle');
const feedbackMessage = document.getElementById('feedbackMessage');
const closeModalBtn = document.getElementById('closeModal');

// Function to shuffle an array
function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

// Function to render the puzzle pairs
function renderPuzzles(shuffledQuestions, shuffledImages) {
    gameBoard.innerHTML = ''; // Clear the board first
    shuffledQuestions.forEach((questionData, index) => {
        const imageData = shuffledImages[index]; // Don't use ID to find — just use order

        const puzzlePair = document.createElement('div');
        puzzlePair.classList.add('puzzle-pair');

        const questionBox = document.createElement('div');
        questionBox.classList.add('question-box');

        const questionElement = document.createElement('div');
        questionElement.classList.add('question');
        questionElement.setAttribute('draggable', 'true');
        questionElement.setAttribute('data-id', questionData.id);
        questionElement.textContent = questionData.question;
        questionBox.appendChild(questionElement);

        const imageBox = document.createElement('div');
        imageBox.classList.add('image-box');

        const imageOption = document.createElement('div');
        imageOption.classList.add('image-option');
        imageOption.setAttribute('data-id', imageData.id); // Use the image's actual ID

        const img = document.createElement('img');
        img.src = imageData.imageSrc;
        img.alt = imageData.imageAlt;

        const placeholder = document.createElement('p');
        placeholder.textContent = 'Drag question here';

        imageOption.appendChild(img);
        imageOption.appendChild(placeholder);
        imageBox.appendChild(imageOption);

        puzzlePair.appendChild(questionBox);
        puzzlePair.appendChild(imageBox);
        gameBoard.appendChild(puzzlePair);
    });

    // Re-add event listeners to the new elements
    const questions = document.querySelectorAll('.question');
    const imageOptions = document.querySelectorAll('.image-option');

    questions.forEach(question => {
        question.addEventListener('dragstart', dragStart);
        question.addEventListener('dragend', dragEnd);
    });

    imageOptions.forEach(option => {
        option.addEventListener('dragover', dragOver);
        option.addEventListener('dragenter', dragEnter);
        option.addEventListener('dragleave', dragLeave);
        option.addEventListener('drop', drop);
    });
}

// Drag and drop functions
function dragStart(e) {
    currentDraggedQuestion = e.target;
    e.dataTransfer.setData('text/plain', e.target.dataset.id);
    setTimeout(() => {
        e.target.classList.add('is-dragged');
    }, 0);
}

function dragEnd(e) {
    e.target.classList.remove('is-dragged');
    currentDraggedQuestion = null;
}

function dragOver(e) {
    e.preventDefault();
}

function dragEnter(e) {
    e.preventDefault();
    this.classList.add('drag-over');
}

function dragLeave() {
    this.classList.remove('drag-over');
}

function drop(e) {
    e.preventDefault();
    this.classList.remove('drag-over');

    const questionId = e.dataTransfer.getData('text/plain');
    const targetImageOption = this;
    const targetImageId = targetImageOption.dataset.id;

    const questionElement = document.querySelector(`.question[data-id="${questionId}"]`);
    if (!questionElement) {
        console.error("Dragged question element not found.");
        return;
    }

    // Check if the target image option already has a question
    const existingQuestionInTarget = targetImageOption.querySelector('.question');
    if (existingQuestionInTarget) {
        // Find the original question-box for the existing question
        const originalQuestionBoxForExisting = existingQuestionInTarget.closest('.puzzle-pair').querySelector('.question-box');
        if (originalQuestionBoxForExisting) {
            originalQuestionBoxForExisting.appendChild(existingQuestionInTarget);
            existingQuestionInTarget.style.cursor = 'grab';
        }

        // Remove its association from userAnswers
        delete userAnswers[existingQuestionInTarget.dataset.id];
        targetImageOption.classList.remove('has-question');
        targetImageOption.querySelector('p').style.display = 'block'; // Show placeholder
    }

    // Move the dragged question to the target image option
    targetImageOption.appendChild(questionElement);
    questionElement.style.cursor = 'default';
    targetImageOption.classList.add('has-question');
    targetImageOption.querySelector('p').style.display = 'none'; // Hide placeholder

    // Update userAnswers: map questionId to imageId
    userAnswers[questionId] = targetImageId;

    currentDraggedQuestion = null;
}

// Function to reset the game board
function resetGameboard() {
    userAnswers = {}; // Reinitialize userAnswers

    // Get all current questions and image options on the board
    const currentQuestions = document.querySelectorAll('.question');
    const currentImageOptions = document.querySelectorAll('.image-option');

    currentQuestions.forEach(question => {
        question.classList.remove('correct', 'incorrect');
        question.style.cursor = 'grab';

        // Find its original question-box parent and move it back
        const originalQuestionBox = question.closest('.puzzle-pair').querySelector('.question-box');
        if (originalQuestionBox) {
            originalQuestionBox.appendChild(question);
        }
    });

    currentImageOptions.forEach(option => {
        option.classList.remove('correct', 'incorrect', 'has-question');
        option.querySelector('p').style.display = 'block'; // Show placeholder
    });
    scoreElement.textContent = '0';
}

// Check answers button
checkAnswersBtn.addEventListener('click', () => {
    let score = 0;

    // Re-query all questions and image options for current state
    const currentQuestions = document.querySelectorAll('.question');
    const currentImageOptions = document.querySelectorAll('.image-option');

    currentQuestions.forEach(question => question.classList.remove('correct', 'incorrect'));
    currentImageOptions.forEach(option => option.classList.remove('correct', 'incorrect'));

    currentQuestions.forEach(questionElement => {
        const questionId = questionElement.dataset.id;
        const parentImageOption = questionElement.closest('.image-option');

        if (parentImageOption) {
            const imageId = parentImageOption.dataset.id;
            if (correctMatches[questionId] === imageId) {
                questionElement.classList.add('correct');
                parentImageOption.classList.add('correct');
                score++;
            } else {
                questionElement.classList.add('incorrect');
                parentImageOption.classList.add('incorrect');
            }
        } else {
            // Question is not dropped, it's incorrect
            questionElement.classList.add('incorrect');
        }
    });

    scoreElement.textContent = score;

    feedbackTitle.textContent = 'Results';
    feedbackMessage.textContent = `You got ${score} out of ${puzzles.length} correct!`;
    feedbackModal.style.display = 'flex';
});

// Show correct answers button
showCorrectBtn.addEventListener('click', () => {
    resetGameboard(); // Clear current state first

    // Place all questions in their correct corresponding image options
    puzzles.forEach(puzzle => {
        const questionElement = document.querySelector(`.question[data-id="${puzzle.id}"]`);
        const correctImageOption = document.querySelector(`.image-option[data-id="${puzzle.id}"]`);

        if (questionElement && correctImageOption) {
            correctImageOption.appendChild(questionElement);
            correctImageOption.classList.add('has-question');
            questionElement.classList.add('correct');
            correctImageOption.classList.add('correct');
            correctImageOption.querySelector('p').style.display = 'none'; // Hide placeholder
            questionElement.style.cursor = 'default';
        }
    });

    scoreElement.textContent = puzzles.length;
    feedbackTitle.textContent = 'Correct Answers';
    feedbackMessage.textContent = 'All correct matches are now shown.';
    feedbackModal.style.display = 'flex';
});

// Close modal button
closeModalBtn.addEventListener('click', () => {
    feedbackModal.style.display = 'none';
});

// Initial setup on page load
document.addEventListener('DOMContentLoaded', () => {
    const shuffledQuestions = shuffleArray([...puzzles]);
    const shuffledImages = shuffleArray([...puzzles]); // Images also need to be shuffled independently
    renderPuzzles(shuffledQuestions, shuffledImages);
});