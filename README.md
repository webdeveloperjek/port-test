# Jeric Portfolio — GitHub Pages Build

This repository is the fully static GitHub Pages version of the portfolio.

Live URL:

- https://webdeveloperjek.github.io/port-test/

## Structure

- `index.html` — portfolio homepage
- `cv/index.html` — printable CV
- `blog/<slug>/index.html` — static blog articles
- `404.html` — GitHub Pages error page
- `assets/` — CSS, JavaScript, images
- `.nojekyll` — prevents Jekyll processing

## Contact form

GitHub Pages cannot run PHP. The contact form validates the fields and opens the visitor's default email application with the message pre-filled.

## Publishing updates

From the repository folder:

```powershell
git add .
git commit -m "Update static portfolio"
git push
```

In GitHub, set **Settings → Pages → Deploy from a branch → main / root**.
