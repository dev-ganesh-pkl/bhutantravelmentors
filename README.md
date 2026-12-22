# Bhutan Travel Mentors

Static website for https://bhutantravelmentors.com, set up to be hosted on **Hostinger** (moved off Netlify).

- Every page, image, `sitemap.xml`, `robots.txt` and `llms.txt` is in this folder: upload the contents to Hostinger's `public_html`.
- `.htaccess` forces HTTPS and serves clean URLs (`/blog/some-post` → `blog/some-post.html`), as Netlify did.
- `form-handler.php` takes the Quote, Live Chat and Guest Review forms and emails them (PHP `mail()`).
  Change `$TO_EMAIL` at the top of that file to change where enquiries go.

## Deploying

Hostinger's built-in Git deployment (hPanel → website → Advanced → GIT) pulls this repo into
`public_html`. A GitHub webhook triggers it, so every push or merge to `main` goes live within seconds.

- Work on a branch, open a pull request, and merge it into `main` to publish.
- If a change does not show up, open hPanel → Advanced → GIT and click **Deploy** by hand.
- `.htaccess` hides `.git`, `.github` and `README.md` from visitors, since the whole repo is deployed.

## URLs (SEO)

Every page has one address, without `.html`: `/about`, `/blog/`, `/blog/<slug>`, `/packages/<slug>`.
Canonical tags, `og:url`, structured data, `sitemap.xml`, `llms.txt` and internal links all use that form,
and `.htaccess` 301-redirects old `.html` addresses (and `/page/` with a trailing slash) to it.
Keep new pages and links in the same form.
