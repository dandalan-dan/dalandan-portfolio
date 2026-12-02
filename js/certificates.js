const certificateViewer = document.getElementById('certificate-viewer');
const certificatePreview = document.getElementById('certificate-preview');
let selectedCertificate;

document.querySelectorAll('.cert-card').forEach((card) => {
  card.addEventListener('click', () => {
    const image = card.querySelector('img');
    selectedCertificate = card;
    certificatePreview.src = image.currentSrc || image.src;
    certificatePreview.alt = image.alt;
    certificateViewer.showModal();
    document.body.classList.add('certificate-viewer-open');
  });
});

certificateViewer.querySelector('.certificate-close').addEventListener('click', () => {
  certificateViewer.close();
});

certificateViewer.addEventListener('click', (event) => {
  if (event.target !== certificateViewer) return;
  const bounds = certificateViewer.getBoundingClientRect();
  if (event.clientX < bounds.left || event.clientX > bounds.right ||
      event.clientY < bounds.top || event.clientY > bounds.bottom) {
    certificateViewer.close();
  }
});

certificateViewer.addEventListener('close', () => {
  document.body.classList.remove('certificate-viewer-open');
  certificatePreview.removeAttribute('src');
  certificatePreview.alt = '';
  selectedCertificate?.focus({ preventScroll: true });
});
