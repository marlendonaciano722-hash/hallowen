<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ghostface - Scary Movie Halloween 2025</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Creepster&family=Nosifer&family=Butcherman&family=Metal+Mania&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #0d0d0d 0%, #1a0000 50%, #000000 100%);
      color: #ffffff;
      font-family: 'Arial', sans-serif;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
    }

    /* Efecto de sangre goteando */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(ellipse at 20% 30%, rgba(139, 0, 0, 0.2) 0%, transparent 50%),
        radial-gradient(ellipse at 80% 70%, rgba(255, 0, 0, 0.15) 0%, transparent 50%),
        radial-gradient(ellipse at 50% 50%, rgba(0, 0, 0, 0.4) 0%, transparent 70%);
      pointer-events: none;
      z-index: 1;
      animation: bloodPulse 8s ease-in-out infinite;
    }

    @keyframes bloodPulse {
      0%, 100% { opacity: 0.7; filter: hue-rotate(0deg); }
      50% { opacity: 1; filter: hue-rotate(10deg); }
    }

    /* Partículas de cuchillos y máscaras */
    .scary-particle {
      position: fixed;
      pointer-events: none;
      z-index: 0;
      opacity: 0.3;
      font-size: 40px;
      animation: scaryFloat 15s infinite ease-in-out;
      filter: drop-shadow(0 0 10px rgba(255, 0, 0, 0.6));
    }

    @keyframes scaryFloat {
      0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0.2; }
      25% { transform: translateY(-100px) translateX(50px) rotate(45deg); opacity: 0.4; }
      50% { transform: translateY(-150px) translateX(-30px) rotate(-45deg); opacity: 0.3; }
      75% { transform: translateY(-80px) translateX(60px) rotate(90deg); opacity: 0.5; }
    }

    .container {
      position: relative;
      z-index: 2;
      max-width: 1300px;
      margin: 40px auto;
      background: linear-gradient(145deg, rgba(20, 0, 0, 0.98), rgba(40, 0, 0, 0.95));
      border: 5px solid #8b0000;
      border-radius: 30px;
      box-shadow: 
        0 0 80px rgba(255, 0, 0, 0.8),
        inset 0 0 60px rgba(0, 0, 0, 0.9),
        0 0 120px rgba(139, 0, 0, 0.6);
      backdrop-filter: blur(20px);
      overflow: hidden;
    }

    /* Header terrorífico */
    header {
      background: linear-gradient(180deg, #000000 0%, #1a0000 50%, #0d0000 100%);
      padding: 60px 40px;
      text-align: center;
      position: relative;
      border-bottom: 6px solid #ff0000;
      overflow: hidden;
    }

    header::after {
      content: '';
      position: absolute;
      bottom: -20px;
      left: 0;
      width: 100%;
      height: 40px;
      background: repeating-linear-gradient(
        90deg,
        transparent,
        transparent 40px,
        #8b0000 40px,
        #8b0000 50px
      );
      filter: drop-shadow(0 10px 8px rgba(255, 0, 0, 0.7));
    }

    .knife-icon {
      font-size: 70px;
      animation: knifeStab 2s infinite;
      display: inline-block;
      margin: 0 30px;
      filter: drop-shadow(0 0 25px #ff0000);
    }

    @keyframes knifeStab {
      0%, 100% { transform: rotate(-20deg) translateY(0); }
      50% { transform: rotate(20deg) translateY(-15px); }
    }

    h1 {
      font-family: 'Nosifer', cursive;
      font-size: 4.5em;
      color: #ffffff;
      text-shadow: 
        0 0 40px #ff0000,
        0 0 80px #ff0000,
        5px 5px 20px rgba(0, 0, 0, 1),
        -2px -2px 10px #8b0000;
      letter-spacing: 12px;
      margin: 30px 0;
      animation: bloodDrip 3s ease-in-out infinite;
      font-weight: 400;
    }

    @keyframes bloodDrip {
      0%, 100% { 
        text-shadow: 
          0 0 40px #ff0000,
          0 0 80px #ff0000,
          5px 5px 20px rgba(0, 0, 0, 1); 
      }
      50% { 
        text-shadow: 
          0 0 60px #ff0000,
          0 0 120px #ff0000,
          5px 8px 25px rgba(0, 0, 0, 1),
          0 15px 30px #8b0000; 
      }
    }

    .subtitle {
      font-family: 'Creepster', cursive;
      font-size: 2.2em;
      color: #ff4444;
      text-shadow: 
        3px 3px 15px rgba(0, 0, 0, 1),
        0 0 30px #ff0000;
      letter-spacing: 6px;
      margin: 15px 0;
    }

    .content {
      padding: 50px 40px;
    }

    .section {
      background: linear-gradient(135deg, rgba(80, 0, 0, 0.5), rgba(40, 0, 0, 0.5));
      margin-bottom: 40px;
      padding: 45px;
      border-radius: 25px;
      border: 4px solid #8b0000;
      position: relative;
      transition: all 0.5s ease;
      box-shadow: 
        0 10px 40px rgba(0, 0, 0, 0.8),
        inset 0 0 20px rgba(255, 0, 0, 0.2);
      animation: sectionFadeIn 1s ease-out forwards;
      opacity: 0;
    }

    .section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, rgba(255, 0, 0, 0.15), transparent);
      opacity: 0;
      transition: opacity 0.5s ease;
      border-radius: 25px;
      pointer-events: none;
    }

    .section:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 
        0 20px 60px rgba(255, 0, 0, 0.6),
        inset 0 0 30px rgba(255, 0, 0, 0.3);
      border-color: #ff0000;
    }

    .section:hover::before {
      opacity: 1;
    }

    h2 {
      font-family: 'Metal Mania', cursive;
      font-size: 3em;
      color: #ff4444;
      margin-bottom: 30px;
      text-transform: uppercase;
      letter-spacing: 5px;
      text-shadow: 
        3px 3px 15px rgba(255, 0, 0, 0.9),
        0 0 40px #ff0000;
      border-bottom: 4px solid rgba(255, 0, 0, 0.5);
      padding-bottom: 20px;
    }

    .quote {
      font-family: 'Butcherman', cursive;
      font-size: 2em;
      color: #ffcccc;
      text-align: center;
      margin: 35px 0;
      padding: 30px;
      background: rgba(139, 0, 0, 0.3);
      border-left: 6px solid #ff0000;
      border-radius: 15px;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.9);
      position: relative;
    }

    .quote::before {
      content: '"';
      font-size: 5em;
      position: absolute;
      left: 20px;
      top: -15px;
      color: #ff0000;
      opacity: 0.6;
    }

    .info {
      line-height: 2.2;
      font-size: 1.3em;
    }

    .info p {
      margin: 20px 0;
      color: #f0f0f0;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.9);
    }

    .info strong {
      color: #ff6666;
      font-size: 1.2em;
      text-shadow: 0 0 15px rgba(255, 0, 0, 0.6);
    }

    .highlight {
      color: #ff4444;
      font-weight: bold;
      font-size: 1.2em;
      margin-right: 10px;
      text-shadow: 0 0 10px rgba(255, 0, 0, 0.8);
    }

    /* Galería de imágenes mejorada */
    .image-gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 40px;
      margin: 50px 0;
    }

    .image-container {
      position: relative;
      overflow: hidden;
      border-radius: 25px;
      box-shadow: 
        0 15px 50px rgba(255, 0, 0, 0.6),
        inset 0 0 20px rgba(0, 0, 0, 0.8);
      transition: all 0.6s ease;
      border: 5px solid #8b0000;
      background: #000;
    }

    .image-container:hover {
      transform: scale(1.1) translateY(-15px) rotate(2deg);
      box-shadow: 
        0 25px 70px rgba(255, 0, 0, 0.9),
        inset 0 0 30px rgba(255, 0, 0, 0.4);
      border-color: #ff0000;
    }

    .image-container img {
      width: 100%;
      height: 450px;
      object-fit: cover;
      display: block;
      transition: all 0.6s ease;
      filter: brightness(0.8) contrast(1.2) saturate(1.1);
    }

    .image-container:hover img {
      transform: scale(1.2);
      filter: brightness(1) contrast(1.3) saturate(1.3);
    }

    .image-label {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(transparent, rgba(0, 0, 0, 0.98));
      padding: 30px;
      color: #ff4444;
      font-size: 1.8em;
      text-align: center;
      font-family: 'Creepster', cursive;
      text-shadow: 
        4px 4px 12px rgba(0, 0, 0, 1),
        0 0 20px #ff0000;
      letter-spacing: 3px;
      transform: translateY(100%);
      transition: transform 0.5s ease;
    }

    .image-container:hover .image-label {
      transform: translateY(0);
    }

    .character-info {
      background: linear-gradient(135deg, rgba(139, 0, 0, 0.4), rgba(80, 0, 0, 0.4));
      padding: 35px;
      border-radius: 20px;
      margin: 30px 0;
      border: 3px solid #8b0000;
      box-shadow: 
        0 10px 35px rgba(0, 0, 0, 0.8),
        inset 0 2px 20px rgba(139, 0, 0, 0.4);
    }

    @keyframes sectionFadeIn {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .section:nth-child(1) { animation-delay: 0.1s; }
    .section:nth-child(2) { animation-delay: 0.2s; }
    .section:nth-child(3) { animation-delay: 0.3s; }
    .section:nth-child(4) { animation-delay: 0.4s; }
    .section:nth-child(5) { animation-delay: 0.5s; }

    footer {
      background: linear-gradient(180deg, #0d0000 0%, #000000 100%);
      padding: 30px;
      text-align: center;
      border-top: 5px solid #ff0000;
      font-family: 'Creepster', cursive;
      font-size: 1.5em;
      color: #ff4444;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 1);
    }

    @media (max-width: 768px) {
      h1 {
        font-size: 2.8em;
        letter-spacing: 5px;
      }

      .container {
        margin: 20px;
        border-radius: 25px;
      }

      .content {
        padding: 40px 25px;
      }

      .section {
        padding: 30px;
      }

      h2 {
        font-size: 2em;
      }

      .knife-icon {
        font-size: 50px;
      }

      .image-gallery {
        grid-template-columns: 1fr;
        gap: 30px;
      }

      .image-container img {
        height: 400px;
      }
    }
  </style>
</head>
<body>
  <!-- Partículas terroríficas -->
  <div class="scary-particle" style="top: 10%; left: 5%; animation-delay: 0s;">🔪</div>
  <div class="scary-particle" style="top: 30%; right: 8%; animation-delay: 2s;">☠️</div>
  <div class="scary-particle" style="top: 60%; left: 10%; animation-delay: 5s;">🎭</div>
  <div class="scary-particle" style="bottom: 30%; right: 12%; animation-delay: 7s;">🔪</div>
  <div class="scary-particle" style="top: 80%; left: 80%; animation-delay: 3s;">💀</div>

  <div class="container">
    <header>
      <span class="knife-icon">🔪</span>
      <h1>GHOSTFACE</h1>
      <span class="knife-icon">🔪</span>
      <p class="subtitle">~ SCARY MOVIE ~</p>
      <p class="subtitle" style="font-size: 1.5em; margin-top: 20px;">Halloween 2025</p>
    </header>

    <div class="content">
      <div class="section">
        <h2>🎭 PARTICIPANTE</h2>
        <p><span class="highlight">Nombre Completo:</span> Allisson Marcelino Martinez</p>
        <p><span class="highlight">Grupo:</span> 501</p>
      </div>

      <div class="section">
        <h2>😱 EL PERSONAJE</h2>
        <div class="quote">
          "¿Cuál es tu película de terror favorita?"
        </div>
        
        <div class="info">
          <p><strong>Nombre:</strong> Ghostface</p>
          <p><strong>Película:</strong> Scary Movie (2000) - Parodia de Scream</p>
          <p><strong>Franquicia Original:</strong> Scream (1996-presente)</p>
          <p><strong>Rol:</strong> Asesino en serie icónico con máscara y cuchillo</p>
          <p><strong>Característica:</strong> Llamadas telefónicas terroríficas preguntando sobre películas de terror</p>
        </div>
      </div>

      <div class="section">
        <h2>📸 GALERÍA DEL DISFRAZ</h2>
        <div class="image-gallery">
          <div class="image-container">
            <img src="foto.jpg" alt="Ghostface - Interior">
            <div class="image-label">🔪 GHOSTFACE</div>
          </div>
          
          <div class="image-container">
            <img src="mar.jpg" alt="Ghostface - Exterior">
            <div class="image-label">😱 SCARY MOVIE</div>
          </div>
        </div>
      </div>

      <div class="section">
        <h2>🎬 HISTORIA DEL PERSONAJE</h2>
        
        <div class="character-info">
          <p><strong>Ghostface</strong> es uno de los villanos más icónicos del cine de terror moderno. Apareció por primera vez en <strong>Scream (1996)</strong>, dirigida por Wes Craven, revolucionando el género de slasher al ser autoconsciente y meta-referencial.</p>
          
          <p style="margin-top: 20px;">La máscara de Ghostface está basada en el cuadro <strong>"El Grito"</strong> de Edvard Munch, y se ha convertido en un símbolo universal del terror. Lo que hace único a este asesino es que <strong>no es una sola persona</strong>, sino una identidad que diferentes personas adoptan a lo largo de las películas.</p>
          
          <p style="margin-top: 20px;">En <strong>Scary Movie (2000)</strong>, la parodia dirigida por los hermanos Wayans, Ghostface se convierte en un personaje cómico que ridiculiza los clichés del género de terror. La película exagera todos los tropos: adolescentes haciendo cosas tontas, el asesino aparentemente invencible, y las clásicas escenas de persecución.</p>
          
          <p style="margin-top: 20px;">El elemento más memorable de Ghostface son sus <strong>llamadas telefónicas</strong>, donde interroga a sus víctimas sobre películas de terror antes de atacarlas. Su frase icónica <strong>"¿Cuál es tu película de terror favorita?"</strong> se ha convertido en parte de la cultura popular.</p>
        </div>
      </div>

      <div class="section">
        <h2>🎭 IMPACTO CULTURAL</h2>
        
        <div class="info">
          <p><strong>🎥 Cine de Terror Revolucionario:</strong> Scream revivió el género slasher en los 90s, combinando terror genuino con comentario meta sobre el mismo género.</p>
          
          <p><strong>😂 Parodia Exitosa:</strong> Scary Movie se convirtió en una de las parodias más exitosas de todos los tiempos, generando 5 secuelas y recaudando más de $800 millones a nivel mundial.</p>
          
          <p><strong>🎭 Máscara Icónica:</strong> La máscara de Ghostface es una de las más reconocibles de Halloween, vendiendo millones de unidades cada año desde 1996.</p>
          
          <p><strong>📞 Cultura Pop:</strong> Las llamadas telefónicas de Ghostface han sido parodiadas innumerables veces en series, películas y memes de internet.</p>
          
          <p><strong>🔪 Franquicia Duradera:</strong> Scream sigue siendo relevante con nuevas entregas, la más reciente en 2023, demostrando el poder perdurable del personaje.</p>
        </div>
      </div>

      <div class="section">
        <h2>💀 ELEMENTOS DEL DISFRAZ</h2>
        
        <div class="character-info">
          <p><strong>🎭 La Máscara:</strong> Rostro blanco alargado con expresión de grito, ojos negros vacíos y boca abierta. Inspirada en "El Grito" de Munch.</p>
          
          <p style="margin-top: 15px;"><strong>👘 La Túnica:</strong> Capa negra larga y holgada que cubre todo el cuerpo, permitiendo movimientos dramáticos y ocultando la identidad.</p>
          
          <p style="margin-top: 15px;"><strong>🔪 El Cuchillo:</strong> Cuchillo de cacería grande y brillante, el arma característica del asesino.</p>
          
          <p style="margin-top: 15px;"><strong>📱 El Teléfono:</strong> Accesorio opcional pero icónico, usado para las llamadas terroríficas.</p>
          
          <p style="margin-top: 15px;"><strong>🖐️ Los Guantes:</strong> Guantes negros para completar el look misterioso y amenazante.</p>
        </div>
      </div>
    </div>

    <footer>
      <p>👻 Halloween 2025 🔪 Scary Movie 💀</p>
      <p style="font-size: 0.8em; margin-top: 10px; font-family: Arial;">© 2025 - Presentación de Disfraz</p>
    </footer>
  </div>
</body>
</html>