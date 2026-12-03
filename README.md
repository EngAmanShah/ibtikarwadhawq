<div align="center">

<a href="https://ibtikarwadhawq.com">
  <img src="docs/screenshots/banner.webp" alt="Ibtikar Wa Dhawq: Arabic-first CMS and SEO website" width="100%" />
</a>

<h1>Ibtikar Wa Dhawq · ابتكار وذوق للمقاولات</h1>

<p><b>A custom Arabic-first (RTL) CMS and SEO website for a finishing and interior-design contractor in Jubail and Al-Ahsa, Saudi Arabia.</b></p>

<p>
  <a href="https://ibtikarwadhawq.com"><img src="https://img.shields.io/badge/Live%20Site-ibtikarwadhawq.com-B8976A?style=for-the-badge&logo=googlechrome&logoColor=white" /></a>
  <img src="https://img.shields.io/badge/Status-In%20Production-22C55E?style=for-the-badge" />
</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-5.7+%20%2F%20MariaDB%2010.3+-4479A1?style=flat-square&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Blade-RTL%20%C2%B7%20Arabic-F05340?style=flat-square&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/SEO-Schema.org%20%C2%B7%20Sitemap%20%C2%B7%20llms.txt-4285F4?style=flat-square&logo=google&logoColor=white" />
  <img src="https://img.shields.io/badge/Images-WebP%20%2B%20srcset-0EA5E9?style=flat-square" />
  <img src="https://img.shields.io/badge/Hosting-cPanel%20Ready-FF6C2C?style=flat-square&logo=cpanel&logoColor=white" />
</p>

<p>
  <a href="#-overview">Overview</a> ·
  <a href="#-screenshots">Screenshots</a> ·
  <a href="#-features">Features</a> ·
  <a href="#-architecture">Architecture</a> ·
  <a href="#-installation">Installation</a> ·
  <a href="#-seo-playbook">SEO</a> ·
  <a href="#-author">Author</a>
</p>

</div>

---

## 📌 Overview

**Ibtikar Wa Dhawq Contracting** (ابتكار وذوق للمقاولات) delivers finishing, interior design, woodwork and landscaping projects across Saudi Arabia's Eastern Province. The company needed more than a static brochure site. It needed a website the owner could **run without a developer**, one that **ranks on Google** for local searches in Jubail and Al-Ahsa and **turns visitors into leads**.

This repository contains the full platform, built from scratch on **Laravel 12**:

| | |
|---|---|
| 🌐 **Public website** | Fast, fully RTL Arabic site: home, about, services, service detail pages, an SEO article library, city landing pages, official documents and a contact form |
| 🛠️ **Admin studio** | A schema-driven Arabic control panel where every page, section, image and SEO field is editable, with no code changes needed |
| 📥 **Lead pipeline** | Contact requests saved to the database with statuses, notes, search and Excel-ready CSV export |
| 📈 **Built-in analytics** | Privacy-friendly visit tracking (no cookies, no personal data), a 14-day traffic chart and a top-pages report |
| 🔍 **Technical SEO** | Canonical host enforcement, schema.org JSON-LD graph, dynamic `sitemap.xml`, `llms.txt` for AI search engines, and per-page meta |
| ⚡ **Performance** | Automatic WebP conversion with responsive `srcset` variants (480 / 768 / 1200 px) |
| 🚀 **One-click install** | A browser-based setup wizard designed for shared cPanel hosting, with no SSH required |

---

## 🖼️ Screenshots

### Desktop

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/desktop-home.webp" alt="Home page hero" /></td>
    <td width="50%"><img src="docs/screenshots/desktop-services.webp" alt="Services grid" /></td>
  </tr>
  <tr>
    <td align="center"><b>Home: hero section</b><br/><sub>Layered image collage, dual call-to-action and a sticky glass navbar</sub></td>
    <td align="center"><b>Services overview</b><br/><sub>Finishing · Design & Decor · Woodwork & Doors · Landscaping</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/desktop-about.webp" alt="About section" /></td>
    <td width="50%"><img src="docs/screenshots/desktop-quality.webp" alt="Finishing quality section" /></td>
  </tr>
  <tr>
    <td align="center"><b>About the company</b></td>
    <td align="center"><b>Finishing-quality highlights</b></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/desktop-service.webp" alt="Service detail page" /></td>
    <td width="50%"><img src="docs/screenshots/desktop-article.webp" alt="SEO article page" /></td>
  </tr>
  <tr>
    <td align="center"><b>Service detail page</b><br/><sub>Breadcrumbs and a consultation CTA</sub></td>
    <td align="center"><b>Long-form SEO article</b><br/><sub>Table of contents, reading time and a sticky lead card</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/desktop-location.webp" alt="City landing page" /></td>
    <td width="50%"><img src="docs/screenshots/desktop-contact.webp" alt="Contact form" /></td>
  </tr>
  <tr>
    <td align="center"><b>City landing page: Jubail</b><br/><sub>Local-SEO pages for Jubail, Hofuf, Mubarraz and Dammam</sub></td>
    <td align="center"><b>Lead form</b><br/><sub>Service and space type, rate-limited, saved straight to the admin pipeline</sub></td>
  </tr>
</table>

<p align="center"><img src="docs/screenshots/desktop-footer.webp" alt="Footer" width="70%" /><br/><sub><b>Footer:</b> quick links, service areas, contact details and social channels</sub></p>

### Mobile

<p align="center">
  <img src="docs/screenshots/mobile-showcase.webp" alt="Mobile screens" width="100%" />
  <br/><sub>Mobile-first RTL layout: slide-in navigation, a fluid hero and card-based services, with a floating WhatsApp button on every page</sub>
</p>

---

## ✨ Features

<details open>
<summary><b>🌐 Public Website</b></summary>
<br/>

- **Fully RTL Arabic UI** (`ar-SA` locale, `Asia/Riyadh` timezone, Arabic validation messages)
- **Pages:** Home · About · Services · Service details · Articles · Article · Official documents · Contact
- **Local SEO landing pages:** `/locations/{city}` for Jubail, Hofuf, Mubarraz and Dammam
- **Article library:** long-form keyword articles with a table of contents, reading time, related services and in-article lead CTAs
- **Lead capture form:** name, phone, service, space type and details, throttled to **6 requests/minute**
- **Floating WhatsApp button** and a downloadable **company profile PDF**
- Responsive images served as **WebP with `srcset`**, so phones never download desktop-sized photos

</details>

<details open>
<summary><b>🛠️ Admin Studio (<code>/admin</code>)</b></summary>
<br/>

| Module | What the owner can do |
|---|---|
| **Dashboard** | 14-day visits chart, this week vs last week, top 5 pages (30 days), and a **site-health checklist** (logo, favicon, phones, WhatsApp, SEO descriptions, service images) with one-click fixes |
| **Pages & Settings** | Edit every section of every page. Forms are **generated automatically from `config/cms.php`** |
| **Services** | Create, edit, reorder and hide services and their sub-items |
| **Slides / Clients / Documents / Branches** | Simple CRUD lists with **drag-and-drop ordering** and **show/hide toggles** (AJAX) |
| **Content Blocks** | Grouped reusable blocks for flexible sections |
| **Leads** | Status pipeline, internal notes, search by name/phone/message, and **CSV export with UTF-8 BOM** so Arabic opens correctly in Excel |
| **Account** | Update admin credentials |

**Schema-driven forms.** The admin is built from one config file. Adding a field is a single line, with no new views or controllers:

```php
// config/cms.php
['key' => 'home_hero_title', 'label' => 'العنوان الرئيسي', 'type' => 'textarea', 'rows' => 2],
```

Supported field types: `text` · `textarea` · `image` · `file` · `color` · `url` · `email` · `phone` · `code` · `toggle` · `list`

</details>

<details open>
<summary><b>🔐 Security</b></summary>
<br/>

- Custom `SecurityHeaders` middleware:
  - `X-Content-Type-Options: nosniff` · `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin` · `Cross-Origin-Opener-Policy: same-origin`
  - `Permissions-Policy` disabling camera, microphone, geolocation and payment
  - `Strict-Transport-Security` on HTTPS
- `X-Robots-Tag: noindex, nofollow` on `/admin` and `/install`
- **Login throttling** (6 attempts/minute) and **lead-form throttling**
- Installer locked after setup (`storage/app/installed.lock`) via the `EnsureInstalled` middleware
- Hardened `public/uploads/.htaccess`
- Analytics store **no cookies, no IPs and no personal data**. Bots and logged-in admins are excluded.

</details>

<details open>
<summary><b>⚡ Performance</b></summary>
<br/>

- Uploaded images are **compressed to WebP** automatically
- Responsive variants at **480 / 768 / 1200 px** are generated on upload and used in `srcset`
- Variants for older images can be generated on demand with `php artisan assets:variants`
- Lightweight stack: no SPA framework, Blade-rendered HTML and file-based cache, all suited to shared hosting

</details>

---

## 🏗️ Architecture

```mermaid
flowchart LR
    V([👤 Visitor]) -->|HTTPS| SH[SecurityHeaders<br/>canonical host · headers]
    SH --> TV[TrackVisit<br/>cookie-free analytics]
    TV --> SC[SiteController]
    SC --> BL[Blade RTL Views]
    SC --> SEO[Schema.org JSON-LD<br/>sitemap.xml · llms.txt]
    V -->|Contact form| LD[(Leads)]

    A([🧑‍💼 Owner]) -->|/admin| AUTH[Auth + throttle]
    AUTH --> ADM[Admin Studio]
    ADM --> CFG[config/cms.php<br/>schema-driven forms]
    ADM --> UP[Uploader<br/>WebP + srcset variants]
    ADM --> DB[(MySQL<br/>services · slides · clients<br/>documents · branches · blocks<br/>settings · visits · leads)]
    LD --> DB
    SC --> DB

    style SH fill:#2B2D31,stroke:#B8976A,color:#fff
    style TV fill:#2B2D31,stroke:#B8976A,color:#fff
    style SEO fill:#B8976A,stroke:#fff,color:#fff
    style ADM fill:#B8976A,stroke:#fff,color:#fff
    style DB fill:#1E3A8A,stroke:#fff,color:#fff
```

### Route map

| Area | Routes |
|---|---|
| **Public** | `/` · `/about` · `/services` · `/services/{slug}` · `/articles` · `/articles/{slug}` · `/documents` · `/contact` · `/locations/{slug}` |
| **Machine-readable** | `/sitemap.xml` · `/llms.txt` · `/index.html → / (301)` |
| **Installer** | `/install` → requirements → database (with live connection test) → admin account → done |
| **Admin** | `/admin` · `/admin/pages/{page}` · `/admin/services` · `/admin/slides` · `/admin/clients` · `/admin/documents` · `/admin/branches` · `/admin/blocks/{group}` · `/admin/leads` · `/admin/account` |

### Project structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── SiteController.php        # public pages, lead capture, sitemap, llms.txt
│   │   ├── InstallController.php     # browser setup wizard
│   │   └── Admin/                    # dashboard, pages, services, leads, CRUD modules
│   └── Middleware/
│       ├── SecurityHeaders.php       # canonical host + security headers
│       ├── TrackVisit.php            # cookie-free analytics
│       └── EnsureInstalled.php       # installer gate
├── Models/                           # Service, ServiceItem, Slide, Client, Document,
│                                     # Branch, Block, Lead, Visit, Setting, Activity
└── Support/
    ├── Schema.php                    # schema.org JSON-LD graph builder
    ├── ImageVariants.php             # responsive WebP variants
    ├── Uploader.php                  # upload + compression pipeline
    ├── Articles.php                  # article library loader
    └── Fields.php                    # schema-driven form fields
config/cms.php                        # ⭐ single source of truth for the admin UI
resources/
├── content/articles.php              # SEO article content
└── views/{site,admin,install}/       # Blade templates (RTL)
```

---

## 🚀 Installation

### Option A: Shared hosting (cPanel), the way it runs in production

1. Upload the project to `public_html` and extract it. If possible, point the domain's document root to `public/`. If not, the included `.htaccess` handles routing.
2. In **cPanel → MySQL Databases**, create a database and a user with **ALL PRIVILEGES**.
3. Open the domain in a browser. The **installer wizard** starts automatically:
   **Server check → Database → Admin account → Done.** Existing site content is imported automatically.
4. Sign in at `https://your-domain/admin`.

> To reinstall, delete `storage/app/installed.lock` and open the domain again. ⚠️ This wipes all data.

### Option B: Local development

```bash
git clone https://github.com/EngAmanShah/ibtikarwadhawq.git
cd ibtikarwadhawq
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE / DB_USERNAME / DB_PASSWORD in .env
php artisan migrate --seed
php artisan serve
```

### Requirements

| | |
|---|---|
| PHP | **8.2+** with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `ctype`, `bcmath`, and `gd` for image compression |
| Database | MySQL 5.7+ or MariaDB 10.3+ |
| Writable | `storage/`, `bootstrap/cache/`, `public/uploads/`, and the project root (to create `.env`) |

---

## 🔍 SEO Playbook

What's built in, and the post-deploy checklist:

- [x] **Canonical host lock:** `www` → non-`www` 301 redirects, and preview/localhost URLs are ignored in favour of `CANONICAL_URL`
- [x] **Schema.org JSON-LD graph:** business entity with branches and services, `WebSite` with `SearchAction`, `WebPage` and breadcrumbs
- [x] **Dynamic `sitemap.xml`** covering pages, services, articles and city landing pages
- [x] **`llms.txt`** so AI assistants and answer engines can understand the business
- [x] **Per-page SEO fields** editable from the admin, with the dashboard flagging descriptions under 70 characters
- [x] **City landing pages and keyword articles** targeting Jubail, Al-Ahsa (Hofuf, Mubarraz) and Dammam

After deploying:

```bash
php artisan migrate            # fixes any stored preview URL in settings
php artisan assets:variants    # builds srcset variants for existing images
```

Then submit `https://ibtikarwadhawq.com/sitemap.xml` in **Google Search Console** and inspect the homepage to confirm the canonical URL.

---

## 🧰 Tech Stack

<p>
  <img src="https://skillicons.dev/icons?i=laravel,php,mysql,html,css,js,apache,git,github&theme=dark" />
</p>

---

## 👨‍💻 Author

<table>
  <tr>
    <td>
      <b>Engr. Aman Shah</b>: Full-Stack Developer &amp; Application Security Engineer<br/>
      Laravel · Next.js · Odoo · .NET · Secure, SEO-ready platforms for Saudi and GCC businesses<br/><br/>
      <a href="https://aman-portfolio-drab.vercel.app"><img src="https://img.shields.io/badge/Portfolio-0EA5E9?style=flat-square&logo=vercel&logoColor=white" /></a>
      <a href="https://www.linkedin.com/in/engr-amanshah/"><img src="https://img.shields.io/badge/LinkedIn-0A66C2?style=flat-square&logo=linkedin&logoColor=white" /></a>
      <a href="https://github.com/EngAmanShah"><img src="https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white" /></a>
      <a href="https://www.brandraize.com"><img src="https://img.shields.io/badge/BrandRaize-111827?style=flat-square&logo=googlechrome&logoColor=white" /></a>
    </td>
  </tr>
</table>

> 💼 Need a website like this for your business, with an Arabic CMS, local SEO and a lead pipeline? [Let's talk](https://www.linkedin.com/in/engr-amanshah/).

---

<div align="center">
<sub>Built for <b>Ibtikar Wa Dhawq Contracting</b> · Jubail &amp; Al-Ahsa, Saudi Arabia 🇸🇦<br/>
Content, brand and imagery © Ibtikar Wa Dhawq Contracting. Source code shared for portfolio purposes.</sub>
</div>
