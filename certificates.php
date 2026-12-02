<?php
$page = 'certificates';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificates - Danielle's Lounges</title>
  <link rel="icon" type="image/png" href="images/logo.png">
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
  <script src="js/certificates.js" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="certs-page">

  <!-- NAVBAR (fixed) -->
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <!-- PAGE WRAPPER -->
  
  <div class="certs-wrapper">
    
    <!-- BACKGROUND OVERLAY -->
    <div class="certs-bg-overlay"></div>
    <main class="certs-main">
      <div class="certs-header">
        <h1 class="certs-title">CERTIFICATES</h1>
        <p class="certs-subtitle">Here are the achievements I recieved!</p>
    </div>
    <!-- SECTION 1: SQL CODESIGNAL -->
    <section class="cert-section">
      <div class="cert-text left">
        <h2 class="cert-name">SQL CODESIGNAL</h2>
        <p class="cert-desc">Journey into SQL with Taylor Swift</p>
      </div>
      <div class="cert-cards stacked-right">
        <button type="button" class="cert-card card-back" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/sql_cert1.png" alt="SQL CodeSignal certificate 1" class="certificates-pic"></button>
        <button type="button" class="cert-card card-mid" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/sql_cert2.png" alt="SQL CodeSignal certificate 2" class="certificates-pic"></button>
        <button type="button" class="cert-card card-front" aria-haspopup="dialog" aria-controls="certificate-viewer">
          <img src="images/sql_cert3.png" alt="SQL CodeSignal certificate 3" class="certificates-pic">
        </button>
      </div>
    </section>

    <!-- SECTION 2: CISCO LEARNING NETWORK -->
    <section class="cert-section reverse">
      <div class="cert-cards stacked-left">
        <button type="button" class="cert-card card-back" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/getting-started-cisco_cert.png" alt="Getting Started with Cisco Packet Tracer certificate" class="certificates-pic"></button>
        <button type="button" class="cert-card card-front" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/intro-to-packet-exam-cisco_cert.png" alt="Introduction to Cisco Packet Tracer exam certificate" class="certificates-pic">
        </button>
      </div>
      <div class="cert-text right">
        <h2 class="cert-name">CISCO LEARNING<br>NETWORK</h2>
        <p class="cert-desc">Introduction to Cisco Packet Tracer</p>
      </div>
    </section>

    <!-- SECTION 3: IT SEMINARS -->
    <section class="cert-section">
      <div class="cert-text left">
        <h2 class="cert-name">IT SEMINARS</h2>
        <p class="cert-desc">IT-related seminars attended during<br>ITlympics 2025</p>
      </div>
      <div class="cert-cards stacked-rights">
        <button type="button" class="cert-card card-left-back" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/ITlympics_cert1.jpg" alt="ITlympics 2025 seminar certificate 1" class="certificates-pic"></button>
        <button type="button" class="cert-card card-left-front" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/ITlympics_cert2.jpg" alt="ITlympics 2025 seminar certificate 2" class="certificates-pic"></button>
        <button type="button" class="cert-card card-right-back" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/ITlympics_cert3.jpg" alt="ITlympics 2025 seminar certificate 3" class="certificates-pic"></button>
        <button type="button" class="cert-card card-right-front" aria-haspopup="dialog" aria-controls="certificate-viewer"><img src="images/ITlympics_cert4.jpg" alt="ITlympics 2025 seminar certificate 4" class="certificates-pic"></button>
      </div>
    </section>

  </main>
  </div>

  <dialog id="certificate-viewer" class="certificate-modal" aria-label="Certificate preview">
    <button type="button" class="certificate-close" aria-label="Close certificate viewer" autofocus>&times;</button>
    <img id="certificate-preview" class="certificate-preview" alt="">
  </dialog>

  <!-- FOOTER -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
