<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Bhagavad Gita - An Animated Experience</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tiro+Devanagari+Sanskrit:ital@0;1&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary-color: #FFD700; /* Gold */
            --secondary-color: #FF9A2A; /* Saffron */
            --text-color: #E0E0E0; /* Light Gray */
            --bg-color-start: #0a0e1a;
            --bg-color-end: #1a0a1a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-color);
            background: linear-gradient(45deg, var(--bg-color-start), var(--bg-color-end));
            overflow: hidden;
            position: relative;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Ccircle cx="50" cy="50" r="1" fill="%23ffffff10" /%3E%3Ccircle cx="10" cy="20" r="0.5" fill="%23ffffff10" /%3E%3Ccircle cx="80" cy="70" r="0.7" fill="%23ffffff10" /%3E%3Ccircle cx="30" cy="90" r="0.6" fill="%23ffffff10" /%3E%3Ccircle cx="90" cy="10" r="0.8" fill="%23ffffff10" /%3E%3C/svg%3E');
            animation: move-stars 150s linear infinite;
            z-index: 0;
        }

        @keyframes move-stars {
            from { background-position: 0 0; }
            to { background-position: 1000px 500px; }
        }

        .gita-container {
            position: relative;
            z-index: 1;
            width: 90%;
            max-width: 800px;
            padding: 40px;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            text-align: center;
        }
        
        .header {
            margin-bottom: 30px;
            border-bottom: 1px solid var(--secondary-color);
            padding-bottom: 20px;
        }

        .header h1 {
            font-family: 'Tiro Devanagari Sanskrit', serif;
            font-size: 2.5rem;
            color: var(--primary-color);
            font-weight: 600;
            letter-spacing: 2px;
        }

        .header h2 {
            font-size: 1.2rem;
            color: var(--secondary-color);
            font-weight: 300;
        }
        
        .shloka-content {
            min-height: 220px; /* To prevent layout shift during transitions */
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: opacity 0.5s ease-in-out;
            opacity: 1;
        }

        .shloka-content.fading {
            opacity: 0;
        }

        .sanskrit {
            font-family: 'Tiro Devanagari Sanskrit', serif;
            font-size: 2rem;
            color: white;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .transliteration {
            font-family: 'Poppins', sans-serif;
            font-style: italic;
            font-weight: 300;
            font-size: 1.1rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .translation {
            font-size: 1.1rem;
            line-height: 1.6;
            color: var(--text-color);
        }

        .controls {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .control-btn {
            background: transparent;
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .control-btn#play-pause-btn {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .control-btn:hover {
            background: var(--secondary-color);
            color: var(--bg-color-start);
            transform: scale(1.1);
        }
        
        .control-btn#play-pause-btn:hover {
            background: var(--primary-color);
        }

    </style>
</head>
<body>

    <div class="gita-container">
        <div class="header">
            <h1>श्रीमद्भगवद्गीता</h1>
            <h2>The Song of the Lord</h2>
        </div>
        
        <div id="shloka-content" class="shloka-content">
            <p id="sanskrit-text" class="sanskrit"></p>
            <p id="transliteration-text" class="transliteration"></p>
            <p id="translation-text" class="translation"></p>
        </div>

        <div class="controls">
            <button id="prev-btn" class="control-btn"><i class="fas fa-backward"></i></button>
            <button id="play-pause-btn" class="control-btn"><i id="play-pause-icon" class="fas fa-play"></i></button>
            <button id="next-btn" class="control-btn"><i class="fas fa-forward"></i></button>
        </div>
    </div>

    <audio id="shloka-audio"></audio>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // --- DATA: Shlokas with links to live audio from a public source ---
            // These audio files are from the Gita Supersite project by IIT Kanpur.
            const shlokas = [
                {
                    sanskrit: "कर्मण्येवाधिकारस्ते मा फलेषु कदाचन।<br>मा कर्मफलहेतुर्भूर्मा ते सङ्गोऽस्त्वकर्मणि॥",
                    transliteration: "karmaṇy-evādhikāras te mā phaleṣu kadācana |<br>mā karma-phala-hetur bhūr mā te saṅgo 'stv akarmaṇi ||",
                    translation: "You have a right to perform your prescribed duty, but you are not entitled to the fruits of action. Never consider yourself the cause of the results of your activities, and never be attached to not doing your duty.",
                    audioSrc: "audio/my_shlokas_1.mp3" // Chapter 2, Verse 47
                },
                {
                    sanskrit: "यदा यदा हि धर्मस्य ग्लानिर्भवति भारत ।<br>अभ्युत्थानमधर्मस्य तदात्मानं सृजाम्यहम् ॥",
                    transliteration: "yadā yadā hi dharmasya glānir bhavati bhārata |<br>abhyutthānam adharmasya tadātmānaṁ sṛjāmyaham ||",
                    translation: "Whenever and wherever there is a decline in religious practice, O descendant of Bharata, and a predominant rise of irreligion—at that time I descend Myself.",
                    audioSrc: "https://www.gitasupersite.iitk.ac.in/sites/default/files/Audio/4_7.mp3" // Chapter 4, Verse 7
                },
                {
                    sanskrit: "पत्रं पुष्पं फलं तोयं यो मे भक्त्या प्रयच्छति।<br>तदहं भक्त्युपहृतमश्नामि प्रयतात्मनः॥",
                    transliteration: "patraṁ puṣpaṁ phalaṁ toyaṁ yo me bhaktyā prayacchati |<br>tad ahaṁ bhakty-upahṛtam aśnāmi prayatātmanaḥ ||",
                    translation: "If one offers Me with love and devotion a leaf, a flower, a fruit, or water, I will accept it.",
                    audioSrc: "https://www.gitasupersite.iitk.ac.in/sites/default/files/Audio/9_26.mp3" // Chapter 9, Verse 26
                },
                {
                    sanskrit: "सर्वधर्मान्परित्यज्य मामेकं शरणं व्रज।<br>अहं त्वा सर्वपापेभ्यो मोक्षयिष्यामि मा शुचः॥",
                    transliteration: "sarva-dharmān parityajya mām ekaṁ śaraṇaṁ vraja |<br>ahaṁ tvāṁ sarva-pāpebhyo mokṣayiṣyāmi mā śucaḥ ||",
                    translation: "Abandon all varieties of religion and just surrender unto Me. I shall deliver you from all sinful reactions. Do not fear.",
                    audioSrc: "https://www.gitasupersite.iitk.ac.in/sites/default/files/Audio/18_66.mp3" // Chapter 18, Verse 66
                }
            ];
            // --- END OF DATA ---


            // DOM Elements
            const shlokaContent = document.getElementById('shloka-content');
            const sanskritText = document.getElementById('sanskrit-text');
            const transliterationText = document.getElementById('transliteration-text');
            const translationText = document.getElementById('translation-text');
            
            const prevBtn = document.getElementById('prev-btn');
            const playPauseBtn = document.getElementById('play-pause-btn');
            const playPauseIcon = document.getElementById('play-pause-icon');
            const nextBtn = document.getElementById('next-btn');
            
            const shlokaAudio = document.getElementById('shloka-audio');

            // State
            let currentShlokaIndex = 0;
            let isPlaying = false;

            // Load a shloka into the UI
            function loadShloka(index) {
                shlokaContent.classList.add('fading');
                setTimeout(() => {
                    const shloka = shlokas[index];
                    sanskritText.innerHTML = shloka.sanskrit;
                    transliterationText.innerHTML = shloka.transliteration;
                    translationText.innerHTML = shloka.translation;
                    shlokaAudio.src = shloka.audioSrc;
                    shlokaContent.classList.remove('fading');
                }, 500);
            }

            function togglePlayPause() {
                if (isPlaying) {
                    shlokaAudio.pause();
                } else {
                    shlokaAudio.play();
                }
            }

            shlokaAudio.addEventListener('play', () => {
                isPlaying = true;
                playPauseIcon.classList.replace('fa-play', 'fa-pause');
            });

            shlokaAudio.addEventListener('pause', () => {
                isPlaying = false;
                playPauseIcon.classList.replace('fa-pause', 'fa-play');
            });

            shlokaAudio.addEventListener('ended', () => {
                nextShloka();
            });

            function nextShloka() {
                currentShlokaIndex = (currentShlokaIndex + 1) % shlokas.length;
                const wasPlaying = isPlaying;
                loadShloka(currentShlokaIndex);
                if (wasPlaying) {
                   shlokaAudio.play();
                }
            }

            function prevShloka() {
                currentShlokaIndex = (currentShlokaIndex - 1 + shlokas.length) % shlokas.length;
                const wasPlaying = isPlaying;
                loadShloka(currentShlokaIndex);
                if (wasPlaying) {
                    shlokaAudio.play();
                }
            }

            playPauseBtn.addEventListener('click', togglePlayPause);
            nextBtn.addEventListener('click', nextShloka);
            prevBtn.addEventListener('click', prevShloka);

            loadShloka(currentShlokaIndex);
        });
    </script>

</body>
</html>