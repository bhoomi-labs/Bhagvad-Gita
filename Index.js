document.addEventListener('DOMContentLoaded', () => {

    // --- 1. STAR GENERATION LOGIC ---
    function createStars() {
        const starContainer = document.getElementById('star-container');
        const starCount = 150; 

        for (let i = 0; i < starCount; i++) {
            const star = document.createElement('div');
            star.classList.add('star');
            
            const x = Math.random() * 100;
            const y = Math.random() * 100;
            const size = Math.random() * 3;
            const duration = Math.random() * 3 + 2;
            
            star.style.left = `${x}%`;
            star.style.top = `${y}%`;
            star.style.width = `${size}px`;
            star.style.height = `${size}px`;
            star.style.animationDuration = `${duration}s`;
            
            starContainer.appendChild(star);
        }
    }
    
    createStars();

    // --- 2. TEXT DATA ---
    const shlokas = [
        { sanskrit: "कर्मण्येवाधिकारस्ते मा फलेषु कदाचन", english: "You have a right to perform your duty, but not to the fruits of your actions." },
        { sanskrit: "यदा यदा हि धर्मस्य ग्लानिर्भवति भारत", english: "Whenever there is a decline in righteousness, O Arjuna, I manifest myself." },
        { sanskrit: "क्रोधाद्भवति संमोहः संमोहात्स्मृतिविभ्रमः", english: "From anger comes delusion; from delusion, the loss of memory." },
        { sanskrit: "श्रद्धावान्ल्लभते ज्ञानं तत्परः संयतेन्द्रियः", english: "A faithful man who is dedicated and has subdued his senses obtains wisdom." },
        { sanskrit: "उद्धरेदात्मनात्मानं नात्मानमवसादयेत्", english: "One must elevate themselves by their own mind, not degrade themselves." }
    ];

    // --- 3. SELECTORS ---
    const container = document.getElementById('landing-container');
    const initialText = document.getElementById('initial-text');
    const prompt = document.getElementById('prompt');
    const armyLeft = document.getElementById('army-left');
    const armyRight = document.getElementById('army-right');
    const chariotGroup = document.getElementById('chariot-group');
    const lightBeam = document.getElementById('light-beam');
    const cosmicBurst = document.getElementById('cosmic-burst');
    const finalContent = document.getElementById('final-content');
    const sanskritText = document.getElementById('sanskrit-text');
    const englishText = document.getElementById('english-text');

    // --- 4. SET CONTENT ---
    const randomIndex = Math.floor(Math.random() * shlokas.length);
    const selectedShloka = shlokas[randomIndex];
    sanskritText.textContent = selectedShloka.sanskrit;
    englishText.textContent = selectedShloka.english;

    let hasInteracted = false;

    // --- 5. ANIMATION TIMELINES ---
    const tl = gsap.timeline({ paused: true });

    // Initial Sequence (Intro text fade, army reveal, chariot spin in)
    tl.to(initialText, { opacity: 0, duration: 1.5, delay: 1 })
      .to([armyLeft, armyRight], { opacity: 0.3, duration: 3, ease: "power1.inOut" }, "-=1")
      .to(cosmicBurst, { opacity: 1, scale: 1, duration: 3, ease: "power1.inOut" }, "<")
      .to(chariotGroup, { opacity: 1, scale: 1, duration: 3, ease: "power1.inOut" }, "<")
      .to(chariotGroup, { rotation: -3, y: "+=10", duration: 3, ease: "power1.inOut" }, "<");

    const mainAnimation = gsap.timeline({ paused: true });

    // Main Revelation & Shift
    mainAnimation
        // 1. Light burst effect
        .to(lightBeam, { opacity: 1, scale: 5, duration: 2, ease: "power2.out" })
        .to(lightBeam, { opacity: 0, duration: 1 })
        
        // 2. Reset rotation/scale snap back
        .to(chariotGroup, { rotation: 0, y: 0, duration: 1.5, ease: "elastic.out(1, 0.75)" }, "-=1.5")
        .to(cosmicBurst, { scale: 1.1, duration: 2, ease: "elastic.out(1, 0.75)" }, "-=1")
        
        // 3. SHIFT LEFT & REVEAL TEXT
        // Move Chariot and Burst to 25% (Center of left half)
        .to([chariotGroup, cosmicBurst], {
            left: "25%", 
            duration: 2,
            ease: "power2.inOut"
        }, "splitScreen")

        // Fade out armies to reduce clutter
        .to([armyLeft, armyRight], { opacity: 0, duration: 1.5 }, "splitScreen")

        // Fade in Text Card on the Right
        .to(finalContent, { 
            opacity: 1, 
            duration: 1.5,
            onStart: () => { finalContent.style.pointerEvents = "auto"; } 
        }, "splitScreen+=0.5");

    // --- 6. INTERACTION HANDLER ---
    function startExperience() {
        if (hasInteracted) return;
        hasInteracted = true;

        // Hide prompt and play first timeline
        gsap.to(prompt, { opacity: 0, duration: 0.5, onComplete: () => prompt.style.display = 'none' });
        tl.play();

        // Auto-play main timeline after delay
        setTimeout(() => {
            mainAnimation.play();
        }, 4000);
    }

    window.addEventListener('scroll', startExperience, { once: true });
    window.addEventListener('mousemove', startExperience, { once: true });
    window.addEventListener('touchstart', startExperience, { once: true });
});