# Danielle's Lounges – PHP / XAMPP

1. Extract the ZIP into `C:\xampp\htdocs` so that `C:\xampp\htdocs\FINAL_PORTFOLIO_RUBIA\index.php` exists.
2. Open XAMPP Control Panel and start Apache. MySQL is not needed.
3. Open http://localhost/FINAL_PORTFOLIO_RUBIA/ in your browser. If Apache uses port 8080, use http://localhost:8080/FINAL_PORTFOLIO_RUBIA/.

All four pages use PHP with shared navigation and footer. The home page includes the introduction, photo card, CV download, skills, and bassist section. Existing CSS, JavaScript, images and CV are retained. No database or Composer required.

## Contact form email

The contact form uses [FormSubmit](https://formsubmit.co/) to forward messages to `danielle.rubia@gmail.com`. It does not use XAMPP's unconfigured local mail server or store a Gmail password. An internet connection is required.

1. Open the Contacts page through Apache and submit a test message.
2. Check `danielle.rubia@gmail.com` (including Spam) for FormSubmit's activation email and click **Activate Form**. Delivery requires this one-time confirmation.
3. Submit another test message and confirm it arrives in your inbox.

Messages include the visitor's name, email, optional phone, subject, and message. FormSubmit sets the visitor's email as Reply-To. The form shows a sending indicator and preserves entered text if submission fails. Without JavaScript, the form submits directly to FormSubmit's hosted flow, which may show a CAPTCHA and its own confirmation page.

To change the destination, update the form's `action` in `contacts.php` and activate the new address. See the [FormSubmit documentation](https://formsubmit.co/documentation).

## Missing videos
The original ZIP did not include these files. Add your own original videos at these exact paths:
- `videos/music1.mp4`
- `videos/music2.mp4`

The pages show a placeholder until the files exist. Google Fonts links remain in the pages; if offline, the browser uses sans-serif fallback fonts. For original offline fonts, copy the `fonts` folder from your original ZIP and restore the two @font-face declarations at the top of your original CSS (the Inter path in the original CSS should be `../fonts/Inter/static/Inter_18pt-Regular.ttf`).
