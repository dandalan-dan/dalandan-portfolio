<?php
$page = 'index';
require_once __DIR__ . '/includes/media.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Danielle's Lounge</title>
  <link rel="icon" type="image/png" href="images/logo.png">
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
  <script src="js/script.js" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="home-page">

  <!-- NAVBAR -->
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <div class="home-bg-overlay" aria-hidden="true"></div>

  <main class="home-main">
  <!-- HERO SECTION -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-overlay"></div>
    <div class="hero-content">

      <!-- Left: text + CTA -->
      <div class="hero-left">
        <h1 id="hero-title" class="hero-title">Danielle's Lounges</h1>
        <section id="about" class="about-text" aria-label="About Danielle Rubia">
          <p class="about-intro">Hi, I'm <strong>DANIELLE RUBIA</strong></p>
          <p class="about-role">Third Year Student in <strong>BSIT</strong></p>
          <p class="about-role">From <strong>Pamantasan ng Lungsod ng Valenzuela</strong></p>
          <ul class="about-list">
            <li>- 21 Years Old</li>
            <li>- Coding Enthusiast</li>
            <li>- Full Stack Developer</li>
          </ul>
          <a href="Rubia_Danielle_CV.pdf" download="Rubia_Danielle_CV.pdf" class="cv-download-btn">Download My CV</a>
        </section>
      </div>

      <!-- Right: Photo card with rotating floating icon -->
      <div class="about-photo-card">
        <img src="images/dalandan.png" alt="Danielle Rubia" class="about-photo">
        <img id="hand-icon" src="images/java.png" alt="" class="hand-icon" aria-hidden="true">
      </div>

    </div>
  </section>

  <!-- SKILLS SECTION -->
  <section id="skills" class="skills-section" aria-labelledby="skills-heading">
    <div class="skills-photo-wrap">
      <img src="images/picme.jpeg" alt="Danielle Rubia" class="skills-photo" width="320" height="427" loading="lazy">
    </div>
    <div class="skills-content">
      <h2 id="skills-heading" class="skills-heading">Tech Stack</h2>
      <div class="skills-grid">
        <div class="skill-item">
          <h3 class="skill-label">Programming</h3>
          <div class="tech-logos">
            <img src="images/csharp.webp" alt="C#" class="tech-logo" width="64" height="64" loading="lazy">
            <img src="images/java.png" alt="Java" class="tech-logo" width="64" height="64" loading="lazy">
            <img src="images/js.jpg" alt="JavaScript" class="tech-logo" width="64" height="64" loading="lazy">
          </div>
          <p class="skill-description">- Specializes in C#, Java and Javascript</p>
        </div>
        <div class="skill-item">
          <h3 class="skill-label">Backend</h3>
          <div class="tech-logos">
            <img src="images/nodejs.png" alt="Node.js" class="tech-logo" width="64" height="64" loading="lazy">
            <span class="tech-logo tech-logo-express" role="img" aria-label="Express.js"></span>
            <img src="images/zod.webp" alt="Zod" class="tech-logo" width="64" height="64" loading="lazy">
          </div>
          <p class="skill-description">- Can Authenticate, control structures</p>
        </div>
        <div class="skill-item">
          <h3 class="skill-label">Frontend</h3>
          <div class="tech-logos">
            <img src="images/js.jpg" alt="JavaScript" class="tech-logo" width="64" height="64" loading="lazy">
            <img src="images/ts.svg" alt="TypeScript" class="tech-logo" width="64" height="64" loading="lazy">
            <img src="images/HTML.png" alt="HTML" class="tech-logo" width="64" height="64" loading="lazy">
            <img src="images/css.svg" alt="CSS" class="tech-logo" width="64" height="64" loading="lazy">
          </div>
          <p class="skill-description">- Can Design UI and UX</p>
        </div>
        <div class="skill-item">
          <h3 class="skill-label">Database</h3>
          <div class="tech-logos">
            <img src="images/mongodb.png" alt="MongoDB" class="tech-logo" width="64" height="64" loading="lazy">
            <img src="images/mysql.png" alt="MySQL" class="tech-logo tech-logo-mysql" width="64" height="64" loading="lazy">
          </div>
          <p class="skill-description">- Data schemas, indexing and management</p>
        </div>
      </div>
    </div>
  </section>
  </main>

  <!-- FOOTER -->
  <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
