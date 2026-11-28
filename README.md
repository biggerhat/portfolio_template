# Design Portfolio (Laravel 12)

A blank, customizable portfolio, built first for a graphic design student applying to design school but usable for any creative or professional field (photography, architecture, development, writing, ...). Everything is edited from `/admin`.

## Quick install (new copy in a minute)
```bash
composer install && npm install && npm run build
php artisan portfolio:install     # asks for site name, starter preset, then admin email + password
php artisan serve
```
Non-interactive: `php artisan portfolio:install --name="Sam Rivera" --email=sam@example.com --generate --preset=photography` (`--generate` prints a random password once; avoid `--password=` because it lands in shell history).
Presets: `general`, `design`, `photography`, `development`, `architecture`, `writing` (edit or add your own in `config/presets.php`).

## Making it fit your field
Admin → Site settings has a **Quick start preset** picker, a **Wording** panel (menu names, the three project section titles, skills heading) and **Sections to show** switches (About/Contact pages, filters, skills, project story, "last updated", education/experience/awards/testimonials). Presets and switches never touch your projects or images.
One install = one person. For several people, run a separate copy of the site for each.

## Setup
```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
# optionally set MAIL_* for email alerts, then either run `php artisan portfolio:install`, or manually:
touch database/database.sqlite
php artisan migrate
php artisan portfolio:admin     # create the admin (prompts for email + password)
php artisan storage:link        # makes uploaded images public
npm run build
php artisan serve
```
Open http://localhost:8000 and log in at `/admin/login`. There are **no default credentials**: the admin account only exists once you create it.

**Admin account:** `php artisan portfolio:admin` creates an admin, or resets the password if the email already exists (use it if you are locked out). `--generate` makes a random password. The dashboard also has a Change password form.

## Features
**Portfolio**
- Projects with summary, description, category, client, year, tools, external link, cover + gallery
- **Brief / Process / Outcome** story sections, with separate *process images* (sketches, drafts)
- Per-project **gallery layout** (stacked, 2-col grid, masonry), captions, alt text, YouTube/Vimeo embeds, lightbox
- **Drag-and-drop ordering** of projects (Projects list) and images (project edit page)
- About page with bio, skills, résumé PDF, plus **education / experience / awards / testimonials** (Admin → Resume & awards)

**Admissions tools**
- **Visibility**: Public, *Unlisted* (reachable only via a private `/p/…` link, noindex) or Draft; optional **per-project password**
- **PDF export** (Admin → PDF export): print-optimised landscape layout with cover page → browser "Save as PDF"
- Link-preview (Open Graph) tags, with a custom share image; project covers are used for project links

**Performance & safety**
- Uploads are auto-resized (max 2400px), converted to WebP with 800px thumbnails, rotated correctly, and **EXIF/GPS data stripped**
- Cookie-free built-in analytics (daily page counters; your own logged-in visits excluded)
- Contact form: honeypot + rate limit, saved to Admin → Messages **and emailed** (to the public contact email, else the admin email)
- Backups: Admin dashboard → Download backup, or `php artisan portfolio:backup` (keeps 10; scheduled nightly at 03:00)

## Going live checklist
1. Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://yourname.com` in `.env` (HTTPS is then forced).
2. Configure `MAIL_MAILER`/`MAIL_*` (SMTP, Postmark, Resend, ...) so contact emails are delivered; until then they go to `storage/logs`.
3. Point the web server at `public/`, run `php artisan optimize`, and keep `storage/` writable.
4. Add a cron entry for nightly backups: `* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1`
5. Buy a domain (`firstnamelastname.com`) and point it at the host; most hosts provide free HTTPS (Let's Encrypt).
6. Create the admin with `php artisan portfolio:admin` on the server (never reuse a password from development). Download a backup before big edits.

## Notes
- SVG uploads are deliberately blocked (they can carry scripts).
- Dev: `npm run dev` for hot reload.
