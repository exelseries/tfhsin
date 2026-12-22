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

All verified NGO facts, statistics, thematic areas, partnerships, and stories are stored in Markdown inside [`docs/`](docs/) for developers and AI assistants:

1. **[`docs/content-architecture.md`](docs/content-architecture.md)** — Organizational overview (RC 66993), Enugu head office, leadership & organogram, all **5 Thematic Areas**, impact metrics, and website photo slot mapping (`IMG-2A`–`IMG-5C`).
2. **[`docs/projects-and-impact.md`](docs/projects-and-impact.md)** — Complete 2014–2024 funded project track record (USAID, US CDC, UNICEF, CCFN, CRS, Save the Children, CCCRN), headline impact counters, and partner/university lists.
3. **[`docs/success-stories.md`](docs/success-stories.md)** — Curated beneficiary stories (ACCESS OVC) and Borno STRES-W2 frontline social worker testimonials.
4. **[`docs/image-replacement-inventory.md`](docs/image-replacement-inventory.md)** — Template image inventory to replace with real THSIN program photography.
5. **[`docs/production-readiness.md`](docs/production-readiness.md)** — Pre-launch security and deployment checklist.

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
