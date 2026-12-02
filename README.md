# Helix 365 website

The coming-soon site for **Helix 365** (helix365.io), powered by Consider IT. It's a Statamic 6 (Laravel 13) flat-file site with one page and a waitlist form.

## What's in here

| Path | What it is |
| --- | --- |
| `resources/views/layout.antlers.html` | Page head: title, meta tags, Rubik font, favicon, optional Google Tag Manager |
| `resources/views/home.antlers.html` | The landing page itself |
| `resources/forms/waitlist.yaml` | The waitlist form: fields, validation, honeypot and email alert |
| `config/helix.php` | Site settings read from the environment (alert email, GTM ID) |
| `public/images/badges/` | Accreditation badges |
| `public/favicon.svg` | Helix favicon |

The page has no front-end build step: no npm or Vite is needed to deploy it.

## Environment variables

Copy `.env.example` to `.env` (locally) or set these on the host:

| Variable | Value |
| --- | --- |
| `APP_KEY` | Generate with `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://helix365.io` |
| `STATAMIC_LICENSE_KEY` | From the Helix 365 site on statamic.com |
| `WAITLIST_ALERT_EMAIL` | Who gets an email for every sign-up (comma-separate several) |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | Email sending, e.g. Postmark, Mailgun, SES or a Microsoft 365 SMTP relay |
| `GTM_ID` | Optional Google Tag Manager container ID |
| `STATAMIC_USERS_PATH`, `STATAMIC_FORM_SUBMISSIONS_PATH` | Only on hosts that wipe files on deploy (see below) |

## Deploying

Run on each deploy:

```bash
composer install --no-dev --optimize-autoloader
php artisan optimize
php please stache:warm
```

`composer.lock` is not committed yet. The first `composer install` creates it. Commit it afterwards so every deploy uses the same versions.

### Keep sign-ups and the admin login safe

Statamic stores the admin user in `users/` and form sign-ups in `storage/forms/`, as files. **On a host that rebuilds the app on every deploy, such as Railway, those files are lost unless they live on a persistent volume.**

On Railway:

1. Add a volume to the service, mounted at `/data`.
2. Set `STATAMIC_USERS_PATH=/data/users` and `STATAMIC_FORM_SUBMISSIONS_PATH=/data/forms`.

On a traditional server (Forge, Ploi, a VPS) these folders persist already, so you can skip this.

### Create the admin login

After the first deploy, run this on the server (on Railway, from the service's shell):

```bash
php please make:user
```

Make it a super user. Then log in at **https://helix365.io/cp**. Sign-ups are under **Forms > Helix 365 waitlist**, where they can be exported to CSV.

### Cloudflare

- DNS: `A @` to the server IP (or `CNAME @` to the host's target on Railway), proxied. `CNAME www` to `helix365.io`, proxied.
- SSL/TLS mode: **Full (strict)**, with **Always Use HTTPS** on.
- Redirect `www.helix365.io/*` to `https://helix365.io/$1`.
- Don't cache `/cp*` or `/!/*` (control panel and form handler).
- Email DNS records (SPF, DKIM, DMARC) must be **DNS only**.

The app already trusts proxy headers (`bootstrap/app.php`), so HTTPS works correctly behind Cloudflare.

## Waitlist form

- Posts to Statamic's form handler with CSRF protection and a honeypot field for spam.
- Every sign-up is stored and emailed to `WAITLIST_ALERT_EMAIL`. The page promises the first 10 sign-ups access straight away, so someone needs to act on these alerts quickly.
- A successful sign-up pushes a `waitlist_signup` event to the dataLayer for Google Tag Manager, to use as the conversion.

## Before launch

- [ ] helix365.io and www.helix365.io load over HTTPS
- [ ] A test sign-up appears in the control panel
- [ ] The alert email arrives, and isn't in spam
- [ ] The form works on desktop and mobile
- [ ] The `waitlist_signup` event shows in GTM preview
- [ ] A cookie consent banner is added if GTM/analytics is switched on
- [ ] Test sign-ups deleted
