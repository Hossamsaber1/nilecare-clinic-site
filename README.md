# Nile Care - demo medical clinic website

Demo company website from the portfolio of demo company sites by Hossam Saber.
A clean, light medical-clinic site (RTL Arabic), fully editable from the
WordPress admin, shipped as a single hardened Docker image.

![Homepage preview](docs/mockup.jpg)

Full-page captures: [desktop](docs/screenshot-desktop.jpg) | [mobile](docs/screenshot-mobile.jpg)

## Stack

- **CMS:** WordPress 6.x (block theme, Site Editor) - every text and image editable from wp-admin.
- **Database:** SQLite (bundled) - no MySQL container needed. On shared hosting with MySQL, standard WordPress works; the theme is database-agnostic.
- **Forms:** Contact Form 7 (bundled, auto-seeded appointment booking form).
- **Proxy:** Caddy 2 - automatic HTTPS, security headers, gzip.
- **CI:** GitHub Actions builds the image and gates on a Trivy scan (fails on HIGH/CRITICAL).

## Run it locally

```bash
docker compose up -d
# open http://localhost:8080 -> WordPress installer (site title + admin user)
```

## Run it on a VPS (auto-HTTPS)

```bash
DOMAIN=nilecare.example.com HTTP_PORT=80 docker compose up -d
```

## Security

- Automatic HTTPS + CSP/security headers (Caddy and app level).
- Login rate limiting, neutral login errors, XML-RPC off, author-enumeration blocked (mu-plugin).
- `DISALLOW_FILE_EDIT`, minor core auto-updates, non-public database directory, no directory indexes.
- Trivy scan gate in CI. Fonts bundled locally (no third-party requests).

## Editing content

- Any headline/paragraph: Site Editor, click and type.
- Any photo (hero, doctors, clinic): click the image, Replace.
- Booking form fields: Contact > حجز موعد.
- Colors and fonts site-wide: Site Editor > Styles.

## For clients: who pays for hosting?

The client pays the host directly; hosting setup is a paid service we deliver.
See `docs/DEPLOY-hostinger.md` for the standard Hostinger-style setup
(shared hosting or VPS).
