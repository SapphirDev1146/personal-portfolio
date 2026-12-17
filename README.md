# Personal Portfolio (HTML5, CSS3, vanilla JS, PHP)

## Run locally (XAMPP)
1. Install XAMPP and start **Apache** in the control panel.
2. Copy this folder to `C:\xampp\htdocs\personal-portfolio`.
3. Open http://localhost/personal-portfolio/

## Personalize
- Edit **`includes/data.php`**: name, title, links, projects, skills (honest levels: Familiar / Beginner / Intermediate / Proficient), visits, video embed URL, gallery, journals, certifications, endorsements, timeline. Items tagged `[Sample]` are placeholders; replace or delete them. Empty lists hide their sections.
- Images go in `assets/images/` (file names match `data.php`). Resume: `assets/documents/resume.pdf` (Download CV appears only when the file exists).
- Accent color and fonts: CSS variables at the top of `assets/css/style.css`.

## Contact form
- Set the recipient in `backend/config.php`.
- XAMPP does not deliver mail by default. Configure `[mail function]` in `php.ini` and `C:\xampp\sendmail\sendmail.ini` with your provider's SMTP (e.g. Gmail app password), then restart Apache. If sending fails the form shows an error; it never claims success falsely. Keep credentials in those server files, never in JavaScript.
- Protections: CSRF token, honeypot, minimum fill time, 60 s rate limit, email validation, header-injection stripping, tag stripping, escaped output.

## Test
Project filters, case-study modal, lightbox (needs real images), career-goal links that preselect the contact subject, skill search/proficiency filters, expandable company visits and journals, resume print/save as PDF, mobile menu (under 640px), back-to-top, empty/invalid/valid form submissions, keyboard Tab navigation, reduced motion (OS setting). Resume download/preview and the Experience video/gallery require real files or URLs in `includes/data.php`/`assets/`.
