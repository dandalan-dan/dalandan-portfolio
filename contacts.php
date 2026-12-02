<?php
$page = 'contacts';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacts - Danielle's Lounges</title>
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
  <script src="js/contacts.js?v=<?= filemtime(__DIR__ . '/js/contacts.js') ?>" defer></script>
  <link rel="icon" type="image/png" href="images/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="contacts-page">

  <!-- NAVBAR -->
  <?php require __DIR__ . '/includes/navbar.php'; ?>

  <!-- BACKGROUND OVERLAY -->
  <div class="contacts-bg-overlay"></div>

  <!-- MAIN CONTENT -->
  <main class="contacts-main">

    <div class="contacts-header">
      <h1 class="contacts-title">CONTACTS</h1>
      <p class="contacts-subtitle">Contact me on these platforms!</p>
    </div>

    <div class="contacts-grid">

      <!-- Email -->
      <div class="contact-item">
        <a href="mailto:danielle.rubia@gmail.com"><img src="images/email.png" alt="Email" class="contact-icon"></a>
        <p class="contact-text"><span class="contact-label">Email:</span> danielle.rubia@gmail.com</p>
      </div>

      <!-- Instagram -->
      <div class="contact-item">
        <a href="https://instagram.com/dalan__dan_"><img src="images/ig.png" alt="Instagram" class="contact-icon"></a>
        <p class="contact-text"><span class="contact-label">Instagram:</span> @dalan__dan_</p>
      </div>

      <!-- Facebook -->
      <div class="contact-item">
        <a href="https://facebook.com/dalandadan23"><img src="images/fb.png" alt="Facebook" class="contact-icon"></a>
        <p class="contact-text"><span class="contact-label">Facebook:</span> Danielle Rubia</p>
      </div>

      <!-- Github -->
      <div class="contact-item">
        <a href="https://github.com/dandalan-dan"><img src="images/git.png" alt="Github" class="contact-icon"></a>
        <p class="contact-text"><span class="contact-label">Github:</span> dandalan-dan</p>
      </div>

    </div>

    <div class="contacts-header contact-form-header">
      <h2 id="contact-form-title" class="contact-form-title">CONTACT ME</h2>
      <p class="contacts-subtitle">Contact me through the form below!</p>
    </div>

    <form id="contact-message-form" class="contact-message-form" method="post" action="https://formsubmit.co/danielle.rubia@gmail.com" aria-labelledby="contact-form-title">
      <input type="hidden" name="_subject" value="New message from Danielle's Lounges">
      <input type="hidden" name="_template" value="table">
      <input type="text" name="_honey" tabindex="-1" autocomplete="off" hidden>
      <div class="message-field">
        <label for="message-name">Name <span class="required-marker" aria-hidden="true">*</span></label>
        <input id="message-name" name="name" type="text" placeholder="Your name" autocomplete="name" maxlength="100" required>
      </div>

      <div class="message-field">
        <label for="message-email">Email <span class="required-marker" aria-hidden="true">*</span></label>
        <input id="message-email" name="email" type="email" placeholder="your.email@example.com" autocomplete="email" maxlength="254" required>
      </div>

      <div class="message-field">
        <label for="message-phone">Phone (Optional)</label>
        <input id="message-phone" name="phone" type="tel" placeholder="+63 000 000 0000" autocomplete="tel" maxlength="40">
      </div>

      <div class="message-field">
        <label for="message-subject">Subject</label>
        <select id="message-subject" name="subject">
          <option value="general">General Inquiry</option>
          <option value="project">Project Collaboration</option>
          <option value="other">Other</option>
        </select>
      </div>

      <div class="message-field message-field-wide">
        <label for="message-body">Message <span class="required-marker" aria-hidden="true">*</span></label>
        <textarea id="message-body" name="message" rows="7" placeholder="Write your message here..." maxlength="5000" required></textarea>
      </div>

      <button type="submit" class="send-message-btn">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <path d="m22 2-7 20-4-9-9-4Z"></path>
          <path d="m22 2-11 11"></path>
        </svg>
        <span class="send-message-label">Send Message</span>
      </button>
      <p id="contact-form-status" class="contact-form-status" role="status" hidden></p>
    </form>

  </main>

  <!-- FOOTER -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
