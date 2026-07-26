# KJA Theme — Kampala Junior Academy (kja.ug)

Custom, hand-coded WordPress theme built to the KJA design mockups. No page
builder, no premium dependencies. Mobile-first, Core-Web-Vitals-friendly,
WCAG AA minded.

- **Requires:** WordPress 6.3+, PHP 7.4+
- **Forms, events calendar, and submission storage are built into the theme** — no forms plugin needed.
- Google Tag Manager (`GTM-WKTD4RTW`) ships pre-configured and editable.

> **Live demo:** a static snapshot of the installed theme (with starter
> content and the real school photos from KJA Digital) is published from
> [`/docs`](docs/) via GitHub Pages: https://ssali-remy.github.io/kja-website/
> Forms don't submit on the static demo — they need the real WordPress
> install. The `docs/` folder is demo-only; exclude it when zipping the
> theme for WordPress.

---

## 1. Installation (Hostinger Cloud)

1. Zip the `kja-theme` folder (or use the provided `kja-theme.zip`).
2. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → upload the zip → **Activate**.
3. Go to **Appearance → KJA Setup** and click **Install starter content**.
   This creates every page (Home, About, Apply, Fees, 4 campus pages, Learning
   pages, Blog, Gallery, Contact, Alumni), the sidebar + footer menus, sample
   news posts and calendar events, and sets the front page and pretty
   permalinks. It never overwrites existing content — safe to run twice.
4. Go to **Settings → General** and confirm the Site Title is
   "Kampala Junior Academy" and the tagline describes the school (used for SEO).
5. In Hostinger's hPanel, enable **LiteSpeed Cache** (see §7).

## 2. Everyday editing (for KJA staff)

### Add a news post
**Posts (News & Blog) → Add New.** Write the story, set a **Featured Image**
(the card photo on the blog page), then **Publish**. It appears automatically
on the Blog page, the homepage "Read the latest from the KJA Blog" list, and
the news teasers.

### Add a calendar event
**Calendar → Add New Event.** Give it a title, fill in **Event Details**
(date, optional end date, location) in the right-hand panel, then **Publish**.
Events appear at `/calendar/` sorted by date; past events hide automatically.

### Edit a staff bio / leadership team
Open **Pages → About Us** (or Home) → click the person's photo, name or role
in the editor and type over it. To add a person, click an existing person's
column, click the three-dot menu → **Duplicate**, then edit the copy.

### Swap or update a photo
The school photos supplied by KJA Digital ship inside the theme at
`assets/img/photos/` and are pre-placed on every page by the starter
content. To change one: click the image in the page editor → toolbar
**Replace** → upload the new photo (match the current size, e.g. 1024×768
for 4:3 slots). Always fill in the **Alt text** field — it is required for
accessibility and helps Google.

If a page still shows a grey "PLACEHOLDER" box (e.g. you installed the
starter content with an older theme build), go to **Appearance → KJA Setup**
and click **"Refresh placeholder pages with the bundled photos"** — it only
touches pages that still contain placeholder images; edited pages are left
alone.

### Change where form emails go
**Appearance → Customize → KJA Site Settings → Forms & Email.** Separate
recipients for admissions inquiries, general contact messages, and alumni
stories. All submissions are *also* stored under **Form Submissions** in the
dashboard, so nothing is lost if an email goes astray.

### Edit the announcement bar / yellow CTA band / footer
**Appearance → Customize → KJA Site Settings** — Announcement Bar, Enrol CTA
Band, Footer, Social Links, Key Links (Parent Portal URL, Apply link).
To hide the yellow band on a single page, edit that page and tick
**KJA Page Options → Hide the yellow "Enrol Your Child" band**.

### Build a new page that looks like the rest of the site
**Pages → Add New** → click the **+** inserter → **Patterns → KJA Sections**.
Every section from the design (stat cards, timeline, campus grid, fee tables,
FAQ accordion, full page layouts) is there — insert, then edit the text.

## 3. Forms

| Form | Shortcode | Where it's used | Notifications go to |
|---|---|---|---|
| Admissions inquiry | `[kja_form type="inquiry"]` | Apply page | Customizer → "Admissions inquiries" |
| General contact | `[kja_form type="contact"]` | Contact page | Customizer → "General contact" |
| Alumni story | `[kja_form type="alumni"]` | Share Your Experience | Customizer → "Alumni stories" |
| Newsletter signup | `[kja_newsletter]` | Footer (automatic) | Stored only (see below) |

Spam protection: honeypot + nonce always on; **reCAPTCHA v3** activates
automatically once you paste keys into Customizer → Forms & Email
(get free keys at https://www.google.com/recaptcha/admin — choose v3).

**Newsletter:** signups are stored under **Form Submissions** (filter by
"newsletter"). When a Mailchimp/Brevo API key is available, install the
provider's official plugin and replace the footer shortcode output — or
export the stored emails and import them. No third-party calls are made
until then.

**Email deliverability:** Hostinger's PHP mail works, but for reliable
delivery configure SMTP (e.g. the free *WP Mail SMTP* plugin with Hostinger's
SMTP or the school's Google Workspace).

## 4. Theme structure (for developers)

```
kja-theme/
├── style.css              Theme header only
├── functions.php          Bootstrap — requires everything in /inc
├── header.php / footer.php  Chrome: announcement bar, sidebar nav, CTA band, footer
├── page.php / index.php / single.php / search.php / 404.php
├── archive-kja_event.php / single-kja_event.php   Calendar
├── inc/
│   ├── setup.php          Theme supports, menus, image sizes
│   ├── enqueue.php        Assets, font preload, perf trims (no jQuery/emoji)
│   ├── customizer.php     All site settings (kja_opt() helper)
│   ├── nav.php            Icon nav walker + fallback menu
│   ├── template-tags.php  Announcement bar, breadcrumbs, CTA band, socials…
│   ├── cpt.php            kja_event + kja_submission post types
│   ├── meta.php           Page options + event details meta boxes
│   ├── forms.php          Form configs, shortcodes, handler, reCAPTCHA
│   ├── blocks.php         Pattern category + block styles
│   ├── schema.php         JSON-LD (EducationalOrganization, NewsArticle, Event)
│   ├── analytics.php      GTM head + noscript snippets
│   ├── seo.php            Meta description/OG fallback (defers to RankMath/Yoast)
│   └── starter.php        One-click starter content installer
├── patterns/              Block patterns (auto-registered from file headers)
└── assets/                css / js / self-hosted Poppins / logo / placeholders
```

Conventions: everything is prefixed `kja_`, text domain `kja`, all output
escaped, all input sanitized + nonce-checked. No build step — plain CSS/JS.

## 5. Recommended plugins (all free)

| Plugin | Why | Cost |
|---|---|---|
| **LiteSpeed Cache** | Page cache + WebP image conversion; native on Hostinger | Free |
| **RankMath SEO** | Meta titles/descriptions per page, sitemaps, redirects. The theme's built-in SEO fallback steps aside automatically | Free tier is enough |
| **WP Mail SMTP** | Reliable form-notification delivery | Free |
| **UpdraftPlus** | Scheduled backups | Free tier |

Nothing with a recurring cost is required. The theme works with zero plugins.

### LiteSpeed Cache quick config (§7 referenced above)
Enable: Cache → ON · Optimize → minify CSS/JS · Image Optimization →
**WebP replacement ON** (serves WebP with automatic fallback) · Browser cache ON.
This plus the theme's single-CSS/single-JS diet is what gets green
Core Web Vitals on 4G.

## 6. Analytics

GTM container `GTM-WKTD4RTW` is injected on every page (head + noscript).
Change or blank the ID under **Customize → KJA Site Settings → Analytics**.
Configure Google Analytics 4 inside GTM itself — no code changes needed.

## 7. Accessibility & performance notes

- Skip-link, keyboard-operable menus (real `<button>` toggles with
  `aria-expanded`), `:focus-visible` outlines, WCAG-AA color pairs
  (black-on-yellow, yellow-on-black).
- One CSS file (~15 KB gzipped), one deferred JS file (~3 KB), three
  self-hosted Poppins woff2 subsets (~24 KB) preloaded; body text uses the
  system font stack (0 KB). No jQuery, no emoji script on the front end.
- Images: native lazy-loading + responsive srcset from WordPress; upload
  JPG/PNG and let LiteSpeed serve WebP.
