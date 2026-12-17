# Bhutan Travel Mentors

Static website for https://bhutantravelmentors.com, set up to be hosted on **Hostinger** (moved off Netlify).

- Every page, image, `sitemap.xml`, `robots.txt` and `llms.txt` is in this folder: upload the contents to Hostinger's `public_html`.
- `.htaccess` forces HTTPS and serves clean URLs (`/blog/some-post` → `blog/some-post.html`), as Netlify did.
- `form-handler.php` takes the Quote, Live Chat and Guest Review forms and emails them (PHP `mail()`).
  Change `$TO_EMAIL` at the top of that file to change where enquiries go.
