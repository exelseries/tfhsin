# THSIN Website Build Brief (For Developers & Muse)

Welcome! This repository powers the official website and Filament CMS for **Twinning for Health Support Initiative Nigeria (THSIN)** (`tfhsin.org`, Registration **RC 66993**).

All offline organizational reports, PDFs, success stories, the official logo, and curated program photography have been extracted and committed to this repository so you have **100% of the source material right here in GitHub**.

---

## 1. Where All Source Materials Live

### Executive Summaries (Start Here)
- [`docs/content-architecture.md`](content-architecture.md) — Organization identity, RC 66993, Vision, Core Values, Leadership & Organogram, Enugu Head Office, Contact details, all **5 Thematic Areas**, impact numbers, and photo placement slots.
- [`docs/projects-and-impact.md`](projects-and-impact.md) — Headline impact counters, full **2014–2024 Funded Projects** track record (USAID, US CDC, UNICEF, CCFN, CRS, Save the Children, CCCRN), and institutional/14-university partners.
- [`docs/success-stories.md`](success-stories.md) — Verified beneficiary stories and Borno STRES-W2 frontline testimonials.
- [`docs/media-catalog.md`](media-catalog.md) — Full index of **every real, web-optimized THSIN photo** inside `public/images/thsin/` with dimensions, source report, and captions.

### Complete Extracted Offline Reports (`docs/source-reports/`)
Every offline `.docx` and `.pdf` report has been converted to searchable Markdown:
1. `docs/source-reports/01-website-thematic-area-profiles.md` — Official website content architecture & 5 Thematic Areas
2. `docs/source-reports/02-thsin-profile-what-we-do-organogram.md` — Profile, What We Do, and Organogram
3. `docs/source-reports/03-harmonized-18-states-asw-training-2024.md` — 2024 18-State National Auxiliary Social Work & Community Surveillance Training (2,000+ certified)
4. `docs/source-reports/04-access-ovc-monthly-dec-2023.md` — ACCESS OVC Monthly Report (Dec 2023)
5. `docs/source-reports/05-access-ovc-q1-fy24.md` — ACCESS OVC Q1 FY24 Report
6. `docs/source-reports/06-access-ovc-q2-fy24.md` — ACCESS OVC Q2 FY24 Report
7. `docs/source-reports/07-startup-kit-enugu-north-sep-2022.md` — Adolescent Vocational Startup Kit Handover (Enugu North, Sep 2022)
8. `docs/source-reports/08-annual-reports-fy20-fy21.md` — FY20–FY21 Annual Care & Support & Activity Reports
9. `docs/source-reports/09-stresw2-borno-reports-and-advocacy.md` — UNICEF STRES-W2 Borno Project, Stakeholders Forum & 4 Advocacy Meetings (BSMWASD, FMHADMSD, NASWE, Ramat Polytechnic)
10. `docs/source-reports/10-aswip-final-project-report-2017.md` — US CDC / CCCRN ASWIP Final Project Report (2017)
11. `docs/source-reports/11-asw-success-stories-borno-2020.md` — Full 38-page Borno STRES-W2 Positive Case Studies & Testimonials (Sep 2020)

### Visual Assets (`public/images/thsin/`)
- **Official THSIN Logo:** `/images/thsin/logo.png` (`public/images/thsin/logo.png`)
- **Curated Program Photography:** Organized by program inside `public/images/thsin/`:
  - `startup-kits-2022/` — Adolescent vocational toolkits & graduation handover
  - `access-ovc-dec-2023/` — 16 Days of Activism, Caregivers' Forum, Adolescent Club, IGA monitoring
  - `access-ovc-q1-fy24/` — Nutrition, food palliatives, community dialogues, JAMB/UTME beneficiaries
  - `access-ovc-q2-fy24/` — Education re-enrolment, IGA enterprise monitoring, health & viral load support
  - `training-18-states-2024/` — Plenary lectures, group role-plays, and graduation certificates across 18 states
  - `borno-stresw2-advocacy/` — UNICEF STRES-W2 stakeholders forum & government/university advocacy meetings
  - `program-pictures/` — Full THSI Program Pictures archive (web-optimized JPEGs)
  - `asw2-training/` — Full ASW 2 Training Pictures archive (web-optimized JPEGs)

---

## 2. Key Rebranding & Build Checklist (Replacing X-NGO Demo)

1. **Brand Identity & Header/Footer:**
   - Replace text-only navbar brand with official **THSIN logo** (`/images/thsin/logo.png`) + clean typography.
   - Adopt THSIN's primary **forest green (`#0F5132` / `#198754`)** and warm gold accent (`#E5A823`) palette across public Blade templates (`resources/views/site/`, `public/theme/`) and the Filament Admin panel (`app/Providers/Filament/`).
   - Official contact details everywhere:
     - **Address:** 112 Ogui Road, Asata, Enugu State, Nigeria
     - **Email:** `info@tfhsin.org`
     - **Phone:** `+234 803 431 2049` | `+234 806 623 3694`
     - **Registration:** RC 66993 (Founded February 2014; transitioned from AIHA Nigeria operations started in 2009)

2. **Replace All Placeholder Demo Data (`database/seeders/NgoDemoSeeder.php`):**
   - Replace *"Amina Bello"* / *"X-NGO"* with **Executive Director Justice Ulunta** and real THSIN narrative.
   - Populate **Thematic Areas / Programmes** (replacing generic fundraising causes) with all 5 THSIN Thematic Areas:
     1. Nutrition and Health
     2. Gender-Based Violence (GBV) and Post-Violence Care
     3. Household Economic Strengthening (HES)
     4. Schooled (Education Support & Institutional School Block Grants)
     5. Capacity Building, Systems Strengthening & Workforce Training
   - Populate **Impact Counters:** `18+` States Reached · `18,580+` Beneficiaries Served · `3,000+` Social Workers Trained · `5,856` Birth Certificates Issued.
   - Populate **Projects / Track Record** (2014–2024: 18-State ASW Training, ACCESS OVC, 4GATES, STRES-W2 Borno, ASWIP, SMILE, STEER).
   - Populate **Gallery**, **Testimonials / Success Stories**, **Partners / Donors** (US CDC, PEPFAR, UNICEF, USAID, AIHA, Caritas Nigeria/CCFN, CRS, Save the Children, CCCRN, NUC, NAPTIP, NPoPC, FIDA, NASOW, NASWE), and **Blog / News** posts using real photos from `docs/media-catalog.md`.
   - Keep **public safeguarding** in mind: never expose personal beneficiary phone numbers or bank details; frame minor stories respectfully per NGO child-protection standards.

3. **Deployment & CI/CD Notes:**
   - Pushing to `main` automatically runs `Laravel CI` (tests) and `Deploy to cPanel (HTTPS API)`.
   - Never commit `.env`, `vendor/`, `node_modules/`, or `*.zip` files.
   - Keep `public/maintenance.html` intact as a fallback page.
