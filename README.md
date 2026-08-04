# Jeric Portfolio — Standalone PHP Conversion

This package is a standalone conversion of the supplied Base44 export. It runs with PHP, HTML, CSS, and vanilla JavaScript and does not require Base44, React, Vite, Tailwind, Node.js, or a Base44 account at runtime.

## Requirements

- PHP 8.1 or newer
- Apache with `mod_rewrite` for clean URLs
- PHP sessions enabled
- A configured PHP mail transport or SMTP integration for server-side contact delivery

The site can also run without URL rewriting by opening `index.php`, `cv.php`, and `blog.php?slug=...` directly.

## Installation

1. Upload every file and folder in this package to the website document root.
2. Open `config.php` and review:
   - `base_path`: leave blank at the domain root, or use a path such as `/portfolio` when installed in a subfolder.
   - `contact_email`: destination address for contact enquiries.
   - `timezone`: defaults to `Asia/Manila`.
3. Confirm the web server permits `.htaccess` overrides and Apache rewrite rules.
4. Configure PHP `mail()` or replace the mail section in `contact.php` with SMTP/PHPMailer on production hosting.
5. Visit the site and test the contact form from the final domain.

## Main routes

- `/` — portfolio homepage
- `/cv` — printable CV
- `/blog/{slug}` — article page
- `/contact` — JSON contact form endpoint

Fallback direct routes:

- `/index.php`
- `/cv.php`
- `/blog.php?slug=core-web-vitals-fixes`
- `/contact.php`

## Folder structure

```text
jeric-portfolio-php/
├── assets/
│   ├── css/style.css
│   ├── images/
│   │   ├── profile.png
│   │   └── projects/
│   └── js/app.js
├── includes/
│   ├── data.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── .htaccess
├── 404.php
├── blog.php
├── config.php
├── contact.php
├── cv.php
└── index.php
```

## What was replaced

- Base44 SDK/auth references were removed.
- React components were rebuilt as server-rendered PHP/HTML.
- Tailwind classes and component styles were consolidated into `assets/css/style.css`.
- Framer Motion behavior was recreated with CSS transitions and vanilla JavaScript.
- React routing was replaced with PHP pages and Apache rewrite rules.
- Project filtering, project modal/gallery, mobile navigation, counters, skill bars, particle canvas, scroll effects, and form submission were rebuilt in `assets/js/app.js`.
- Project artwork was copied into the local `assets/images/projects` folder.

## Contact form behavior

The form includes:

- CSRF validation
- Honeypot spam protection
- Session-based rate limiting
- Name, email, and message validation
- Header-injection protection
- A `mailto:` fallback when server mail is unavailable

For reliable production delivery, SMTP is preferable to basic PHP `mail()`.

## External resources

The website intentionally connects to:

- Google Fonts for typography
- Behance for embedded portfolio showcases
- External links listed in the portfolio content

Removing the Google Fonts imports will make typography fully local/system-based. Behance embeds require internet access.

## Base44 export notes

The supplied export included dormant login, registration, password-reset, and Base44 authentication source files, but those screens were not connected to the active application routes. The exported Base44 authentication client was a placeholder rather than a functioning portable backend. They were therefore not included in this portfolio-only standalone build.

No database is required for the active portfolio, blog, CV, or contact pages.
