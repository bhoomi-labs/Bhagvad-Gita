<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Bhagavad Gita: A Dialogue on Dharma</title>
    <link rel="stylesheet" href="Index.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Tiro+Devanagari+Sanskrit&family=Cinzel:wght@400;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <div id="star-container"></div>

    <div id="landing-container">
      <div id="mist" class="scene-element"></div>
      <div id="army-left" class="army scene-element"></div>
      <div id="army-right" class="army scene-element"></div>

      <div id="cosmic-burst" class="scene-element"></div>

      <div id="chariot-group" class="scene-element">
        <img id="chariot-image" src="img/Gemini.png" alt="Main Visual" />
        <div id="light-beam"></div>
      </div>

      <div id="initial-text" class="scene-element">संशय</div>

      <div id="final-content" class="scene-element">
        <div class="content-card">
          <h1 id="main-title">The Bhagavad Gita</h1>
          <div class="divider"></div>
          <p id="sanskrit-text">कर्मण्येवाधिकारस्ते मा फलेषु कदाचन</p>
          <p id="english-text">
            You have a right to perform your duty, but not to the fruits of your
            actions.
          </p>

          <div id="button-container">
            <div class="primary-actions">
              <a href="Home.html#login" class="cta-button primary">LOGIN</a>
              <a href="Home.html#register" class="cta-button secondary"
                >REGISTER</a
              >
            </div>
            <div class="guest-action">
              <a href="Home.html" class="guest-link">Continue as Guest</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="prompt">Scroll or Move Mouse to Begin</div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="Index.js"></script>

    <div
      id="live-time-container"
      style="
        position: fixed;
        top: 10px;
        width: 100%;
        text-align: center;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        letter-spacing: 1px;
        z-index: 100;
      "
    ></div>

    <script>
      function updateLiveTime() {
        const timeContainer = document.getElementById("live-time-container");
        if (timeContainer) {
          const now = new Date();
          const days = [
            "Sunday",
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday",
          ];
          const months = [
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December",
          ];

          let hours = now.getHours();
          const ampm = hours >= 12 ? "PM" : "AM";
          hours = hours % 12;
          hours = hours ? hours : 12;

          const minutes = now.getMinutes().toString().padStart(2, "0");
          const seconds = now.getSeconds().toString().padStart(2, "0");

          const formattedString = `${days[now.getDay()]}, ${
            months[now.getMonth()]
          } ${now.getDate()}, ${now.getFullYear()} - ${hours}:${minutes}:${seconds} ${ampm}`;
          timeContainer.innerHTML = formattedString;
        }
      }
      updateLiveTime();
      setInterval(updateLiveTime, 1000);
    </script>
  </body>
</html>
