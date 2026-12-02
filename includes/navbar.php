  <?php require __DIR__ . '/loading-screen.php'; ?>
  <header class="navbar">
    <a href="index.php" class="nav-logo">
      <img src="images/logo.png" alt="Danielle's Lounges Logo" class="logo-img">
    </a>
    <nav class="nav-links">
      <?php foreach (['index' => 'HOME', 'projects' => 'PROJECTS', 'certificates' => 'CERTS', 'contacts' => 'CONTACTS'] as $slug => $label): ?>
        <a href="<?= $slug ?>.php" class="nav-btn<?= $page === $slug ? ' active' : '' ?>"<?= $page === $slug ? ' aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </header>
