<?php
$page = 'projects';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects - Danielle's Lounges</title>
  <link rel="icon" type="image/png" href="images/logo.png">
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="projects-page">

  <!-- NAVBAR -->
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <div class="projects-bg-overlay"></div>

  <main class="projects-main">

    <!-- Header -->
    <div class="projects-header">
      <h1 class="projects-title">PROJECTS</h1>
      <p class="projects-subtitle">Here are my works and on-going projects!</p>
    </div>

    <!-- Project Cards -->
    <div class="projects-grid">

      <!-- Replace href with your actual GitHub repo URLs -->

      <a href="https://dandalan-dan.github.io/house-of-origami-homework_project/index.html" target="_blank" rel="noopener noreferrer" class="project-card-link">
        <div class="project-card">
          <div class="project-text">
            <h2 class="project-name">Origami Website</h2>
            <p class="project-desc">
              This is my HTML – CSS – Flexbox – Media Query only project. It contains pictures,
              embedded links, maps and icons showing lively and responsive look. It also has
              mobile support using media query.
            </p>
          </div>
          <div class="project-img-wrap">
            <img src="images/origami_thumbnail.png" alt="Origami Website Screenshot">
          </div>
        </div>
      </a>

      <a href="https://github.com/dandalan-dan/static_ip_routing-cisco_packet_tracer" target="_blank" rel="noopener noreferrer" class="project-card-link">
        <div class="project-card reverse">
          <div class="project-text">
            <h2 class="project-name">Static IP Routing (Cisco)</h2>
            <p class="project-desc">
              Static routing in Cisco networking is a manual method of configuring routing table
              entries, where administrators explicitly define the path to a destination network.
            </p>
          </div>
          <div class="project-img-wrap">
            <img src="images/static-routing_cisco.png" alt="Static IP Routing Cisco Screenshot">
          </div>
        </div>
      </a>

      <a href="https://github.com/dandalan-dan/console-gameshop-locator" target="_blank" rel="noopener noreferrer" class="project-card-link">
        <div class="project-card">
          <div class="project-text">
            <h2 class="project-name">Console Gameshop Locator</h2>
            <p class="project-desc">
              A Java Swing project that allows you to locate nearby Console gameshops around
              the city with the console items/games you want to buy.
            </p>
          </div>
          <div class="project-img-wrap">
            <img src="images/gameshop_java.png" alt="Console Gameshop Locator Screenshot">
          </div>
        </div>
      </a>

      <a href="https://github.com/dandalan-dan/halloween-trick-or-treat-costume" target="_blank" rel="noopener noreferrer" class="project-card-link">
        <div class="project-card reverse">
          <div class="project-text">
            <h2 class="project-name">Halloween Trick or Treat Costume</h2>
            <p class="project-desc">
              A costume simulator game made in Java Swing that lets you customize clothes you
              want. Each costume has their respective scores randomly that will excite you to
              see what combination of outfit has the highest score of hats, clothes and shoes.
            </p>
          </div>
          <div class="project-img-wrap">
            <img src="images/halloween_java.png" alt="Halloween Trick or Treat Costume Screenshot">
          </div>
        </div>
      </a>

      <a href="https://abiyarn-shop.netlify.app/" target="_blank" rel="noopener noreferrer" class="project-card-link">
        <div class="project-card">
          <div class="project-text">
            <h2 class="project-name">Abiyarn Shop</h2>
            <p class="project-desc">
              An e-commerce website for selling handmade crafts and accessories.
            </p>
          </div>
          <div class="project-img-wrap">
            <img src="images/abiyarn.png" alt="Abiyarn Shop Screenshot">
          </div>
        </div>
      </a>

      <a href="https://dandalan-dan.github.io/pokemon-fave-sorter/" target="_blank" rel="noopener noreferrer" class="project-card-link">
        <div class="project-card reverse">
          <div class="project-text">
            <h2 class="project-name">PokeSorter Website</h2>
            <p class="project-desc">
              A website that allows users to sort and favorite their preferred Pokémon.
            </p>
          </div>
          <div class="project-img-wrap">
            <img src="images/pokesorter.png" alt="PokeSorter Website Screenshot">
          </div>
        </div>
      </a>
    </div>
  </main>

  <!-- FOOTER -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
