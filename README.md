# Twinning for Health Support Initiative Nigeria (THSIN) — Official Website & CMS (`tfhsin.org`)

Official Laravel + Filament web portal and NGO content management system for **Twinning for Health Support Initiative Nigeria (THSIN)** (RC 66993), adapted from the open-source MIT-licensed [X-Charity NGO Management System](https://github.com/seunoseya44-tech/x-charity-ngo-management-system).

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Admin CMS:** Filament 4 (staff login, blog posts, pages, events, projects, gallery, documents, testimonials, partners, team, volunteer & contact management)
- **Public Frontend:** Blade templates (`resources/views/site/`), Bootstrap theme, Vite 7 + Tailwind CSS 4
- **Database:** MySQL (cPanel production) / SQLite (local development)

---

## THSIN Knowledge Base (`docs/`)

> **Building with Muse or Collaborating?** Start with **[`docs/MUSE_BUILD_BRIEF.md`](docs/MUSE_BUILD_BRIEF.md)** — it indexes all **11 extracted offline reports** (`docs/source-reports/`), all **629 real web-optimized THSIN photos** (`public/images/thsin/` + [`docs/media-catalog.md`](docs/media-catalog.md)), the official logo (`/images/thsin/logo.png`), and the complete THSIN rebranding checklist.

All verified NGO facts, statistics, thematic areas, partnerships, and stories are stored in Markdown inside [`docs/`](docs/) for developers and AI assistants:

1. **[`docs/MUSE_BUILD_BRIEF.md`](docs/MUSE_BUILD_BRIEF.md)** — Master build & rebranding blueprint for Muse and developers.
2. **[`docs/media-catalog.md`](docs/media-catalog.md)** — Full catalog of all **629 real THSIN photos** in `public/images/thsin/` with captions and source reports.
3. **[`docs/source-reports/`](docs/source-reports/)** — Complete extracted Markdown text of all 11 offline Word & PDF reports (2014–2024).
4. **[`docs/content-architecture.md`](docs/content-architecture.md)** — Organizational overview (RC 66993), Enugu head office, leadership & organogram, all **5 Thematic Areas**, impact metrics, and website photo slot mapping (`IMG-2A`–`IMG-5C`).
5. **[`docs/projects-and-impact.md`](docs/projects-and-impact.md)** — Complete 2014–2024 funded project track record (USAID, US CDC, UNICEF, CCFN, CRS, Save the Children, CCCRN), headline impact counters, and partner/university lists.
6. **[`docs/success-stories.md`](docs/success-stories.md)** — Curated beneficiary stories (ACCESS OVC) and Borno STRES-W2 frontline social worker testimonials.
7. **[`docs/image-replacement-inventory.md`](docs/image-replacement-inventory.md)** — Template image inventory to replace with real THSIN program photography.
8. **[`docs/production-readiness.md`](docs/production-readiness.md)** — Pre-launch security and deployment checklist.

> **Maintenance Page Backup:** The standalone under-maintenance landing page is preserved at [`public/maintenance.html`](public/maintenance.html) with the logo at [`public/assets/logo.png`](public/assets/logo.png).

---

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

---

## Official Organization Contact

- **Head Office:** 112 Ogui Road, Asata, Enugu State, Nigeria
- **Email:** `info@tfhsin.org`
- **Phone / WhatsApp:** `+234 803 431 2049` | `+234 806 623 3694`
- **Registration:** RC 66993 (Founded February 2014)
