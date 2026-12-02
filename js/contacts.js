const contactForm = document.getElementById('contact-message-form');
const contactFormStatus = document.getElementById('contact-form-status');
const sendMessageButton = contactForm.querySelector('.send-message-btn');
const sendMessageLabel = contactForm.querySelector('.send-message-label');
let sendingMessage = false;

function showContactStatus(message, state) {
  contactFormStatus.textContent = message;
  contactFormStatus.dataset.state = state;
  contactFormStatus.hidden = false;
}

contactForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  if (sendingMessage || !contactForm.reportValidity()) return;

  const payload = Object.fromEntries(new FormData(contactForm));
  const subject = contactForm.querySelector('[name="subject"]');
  payload.subject = subject.selectedOptions[0].textContent;
  payload._subject = `Danielle's Lounges: ${payload.subject}`;
  payload._url = window.location.href;

  sendingMessage = true;
  sendMessageButton.disabled = true;
  sendMessageLabel.textContent = 'Sending...';
  contactForm.setAttribute('aria-busy', 'true');
  showContactStatus('Sending your message...', 'pending');

  const controller = new AbortController();
  const timeout = setTimeout(() => controller.abort(), 20000);

  try {
    const endpoint = new URL(contactForm.action);
    endpoint.pathname = `/ajax${endpoint.pathname}`;

    const response = await fetch(endpoint.href, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
      signal: controller.signal,
    });

    const result = await response.json();
    if (!response.ok || (result.success !== true && result.success !== 'true')) {
      if (typeof result.message === 'string' && /activat/i.test(result.message)) {
        showContactStatus('The contact form needs email activation. Please use the email link above for now.', 'error');
        return;
      }
      throw new Error('Message submission failed.');
    }

    contactForm.reset();
    showContactStatus('Thank you! Your message has been submitted successfully.', 'success');
  } catch (error) {
    const message = error.name === 'AbortError'
      ? 'The request timed out. Please try again later or use the email link above.'
      : 'Your message could not be submitted. Please try again or use the email link above.';
    showContactStatus(message, 'error');
  } finally {
    clearTimeout(timeout);
    sendingMessage = false;
    sendMessageButton.disabled = false;
    sendMessageLabel.textContent = 'Send Message';
    contactForm.removeAttribute('aria-busy');
  }
});
