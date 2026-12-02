# Helix 365 website

The coming-soon page for **Helix 365** (helix365.io), powered by Consider IT.

It's a plain static site: no build step, no database, no CMS.

| File | What it is |
| --- | --- |
| `index.html` | The whole page, with its styles inline |
| `images/badges/` | Accreditation badges |
| `favicon.svg` | Helix favicon |

## Hosting

Copy these files into the folder nginx serves (on our server, `/var/www/html`). Or clone the repo there and run `git pull` to update.

## The sign-up form

The form is a placeholder. It shows a thank-you message but **does not send or save sign-ups anywhere yet**. It will be replaced with the Sales Insights form. Don't promote the page until that's done.

## History

The first version of this repo was a Statamic 6 site (commit `2eb9e7d`). We switched to a static page because it's a single page with an external form.
