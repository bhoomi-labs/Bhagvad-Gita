<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids Activities - Bhagavad Gita Adventures</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700&family=Satisfy&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="game.css">
</head>
<body class="min-h-screen flex flex-col">
    <!-- Floral header section -->
    <header class="header-bg text-white py-12 relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center">
                <span class="floating-symbol text-5xl">🕉️</span>
                <h1 class="text-3xl md:text-5xl font-bold mb-2">Bhagavad Gita <span class="holy-symbol">Adventures</span></h1>
                <p class="text-lg md:text-xl max-w-2xl mx-auto">Fun activities to learn about Lord Krishna's divine wisdom</p>
            </div>
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-12">
        <section class="mb-16">
            <div class="text-center mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Explore Exciting Activities</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-amber-300 via-amber-400 to-green-300 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Activity 1 -->
                <div class="activity-card rounded-xl shadow-md overflow-hidden relative p-6">
                    <div class="absolute top-4 right-4 text-2xl opacity-10">🐚</div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Story Time</h3>
                    <p class="text-gray-600 mb-4">Enter the magical world of Krishna's teachings through captivating stories from the Bhagavad Gita</p>
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/998e3843-a074-4d12-aa7a-e2be206fe79a.png" alt="Illustration of Krishna telling stories to children under a banyan tree" class="w-full h-48 object-cover rounded-lg mb-4">
                    <a href="storygame.php" class="explore-btn text-white font-bold py-2 px-6 rounded-full inline-block">Begin Journey</a>
                </div>

                <!-- Activity 2 -->
                <div class="activity-card rounded-xl shadow-md overflow-hidden relative p-6">
                    <div class="absolute top-4 right-4 text-2xl opacity-10">🎨</div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Creative Arts</h3>
                    <p class="text-gray-600 mb-4">Express what you learn through painting, crafts and creative projects inspired by Gita's teachings</p>
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/af5d3188-8e15-4781-9b2f-6aea487bd1e6.png" alt="Colorful art supplies with Hindu symbols like lotus and chakra" class="w-full h-48 object-cover rounded-lg mb-4">
                    <a href="creativearts.php" class="explore-btn text-white font-bold py-2 px-6 rounded-full inline-block">Create Now</a>
                </div>

                <!-- Activity 3 -->
                <div class="activity-card rounded-xl shadow-md overflow-hidden relative p-6">
                    <div class="absolute top-4 right-4 text-2xl opacity-10">🧘</div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Yoga Play</h3>
                    <p class="text-gray-600 mb-4">Learn kid-friendly yoga poses and mindfulness exercises from Krishna's teachings</p>
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ca181b44-b290-42db-9019-eace1dcdea2f.png" alt="Happy children doing yoga poses in nature inspired by Krishna's teachings" class="w-full h-48 object-cover rounded-lg mb-4">
                    <a href="yoga.php" class="explore-btn text-white font-bold py-2 px-6 rounded-full inline-block">Start Poses</a>
                </div>

                <!-- Activity 4 -->
                <div class="activity-card rounded-xl shadow-md overflow-hidden relative p-6">
                    <div class="absolute top-4 right-4 text-2xl opacity-10"></div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Memory Games</h3>
                    <p class="text-gray-600 mb-4">Play interactive quizzes and games that teach Bhagavad Gita values in a fun way</p>
                    <img src="img/11.png" alt="Colorful board game with Krishna-themed characters and symbols" class="w-full h-48 object-cover rounded-lg mb-4">
                    <a href="memorygame.html" class="explore-btn text-white font-bold py-2 px-6 rounded-full inline-block">Play Now</a>
                </div>

                <!-- Activity 5 -->
                <div class="activity-card rounded-xl shadow-md overflow-hidden relative p-6">
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Puzzle Game</h3>
                    <p class="text-gray-600 mb-4">Match the Puzzle according to Question</p>
                    <img src="img/1.jpg" alt="Children happily playing musical instruments and singing Krishna bhajans" class="w-full h-48 object-cover rounded-lg mb-4">
                    <a href="puzzle.php" class="explore-btn text-white font-bold py-2 px-6 rounded-full inline-block">Play Now</a>
                </div>

                <!-- Activity 6 -->
                <div class="activity-card rounded-xl shadow-md overflow-hidden relative p-6">
                    <div class="absolute top-4 right-4 text-2xl opacity-10">🤔</div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Tic-Tac-Toe</h3>
                    <p class="text-gray-600 mb-4">Play Game with your friends and family</p>
                    <img src="img/19.jpg" alt="Group of children sitting in circle discussing with a teacher" class="w-full h-48 object-cover rounded-lg mb-4">
                    <a href="tictactoe.php" class="explore-btn text-white font-bold py-2 px-6 rounded-full inline-block">Join Chat</a>
                </div>
            </div>
        </section>


        <script src="memory.js"></script>
    </main>

    <footer class="bg-indigo-900 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <div class="flex justify-center space-x-4 mb-4">
                <a href="#" class="text-2xl hover:text-amber-400">🌐</a>
                <a href="#" class="text-2xl hover:text-amber-400">📱</a>
                <a href="#" class="text-2xl hover:text-amber-400">📧</a>
            </div>
            <p class="mb-2">Bhagvad Gita </p>
            <p class="text-sm opacity-75">© <?php echo date("Y"); ?> All Rights Reserved | Designed with ♥ for Krishna</p>
        </div>
    </footer>
</body>
</html>
