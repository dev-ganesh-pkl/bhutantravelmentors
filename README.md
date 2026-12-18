# Bhutan Travel Mentors

Static website for https://bhutantravelmentors.com, set up to be hosted on **Hostinger** (moved off Netlify).

- Every page, image, `sitemap.xml`, `robots.txt` and `llms.txt` is in this folder: upload the contents to Hostinger's `public_html`.
- `.htaccess` forces HTTPS and serves clean URLs (`/blog/some-post` → `blog/some-post.html`), as Netlify did.
- `form-handler.php` takes the Quote, Live Chat and Guest Review forms and emails them (PHP `mail()`).
  Change `$TO_EMAIL` at the top of that file to change where enquiries go.

## Deploying

Pushing to `main` deploys automatically (`.github/workflows/deploy.yml`): GitHub Actions uploads the
changed files to Hostinger's `public_html` over FTP, then checks the live site loads.

- Work on a branch, open a pull request, and merge it into `main` to publish.
- Watch a deploy, or re-run one, in the repo's **Actions** tab ("Run workflow" deploys by hand).
- Needs three repository secrets (Settings → Secrets and variables → Actions):
  `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, from hPanel → Files → FTP Accounts.
