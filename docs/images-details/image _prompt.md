# TechWizi — Page-wise Website Image Prompt Pack

Sabhi prompts English me hain (Midjourney / DALL·E / Flux / Ideogram me English best results deta hai).
Ye pack website ke **actual pages** (`resources/views/...`) ke hisab se organized hai — har page ke image slots, file paths, sizes aur ready-to-use prompts ek jagah.
Images ko generate karke `public/images/...` me save karein aur WebP me compress karein.

> **Style direction (updated 2026-12-21):** 3D glassmorphism **nahi** chahiye. Naya style = **bold gradient vector / editorial tech illustration** + **cinematic warm photography**. Glass / 3D words ko negative prompt me explicitly block kiya gaya hai.

---

## 0. Global Style (har prompt par lagoo)

### 0.1 `[BASE_STYLE]` — illustrations & graphics

Hero, OG image, CTA, patterns, decorative graphics.

```text
premium editorial tech illustration, bold flat vector shapes with rich gradient depth, layered geometric composition, dramatic warm lighting, glowing light streaks, floating embers and particles, deep slate-navy #0f172a background, vibrant orange #f97316 and amber #ea580c gradient accents, soft #ffedd5 cream rim light, subtle #c2410c glow, high contrast, clean minimalist composition, ultra detailed, 8k, award-winning commercial quality
```

### 0.2 `[PHOTO_STYLE]` — real photos, mockups & portraits

Team, office, service feature images, project photos, avatars.

```text
professional editorial photography, cinematic warm lighting, shallow depth of field, deep slate-navy #0f172a tones, warm orange #f97316 and amber #ea580c accents, soft #ffedd5 highlights, high contrast, crisp focus, clean composition, ultra detailed, 8k, award-winning commercial quality
```

### 0.3 `[CARD_STYLE]` — project card illustrations

Project cards on `/` and `/projects`.

```text
clean modern illustration, warm cream #ffedd5 to orange #f97316 gradient background, bold flat vector shapes with rich gradient depth, soft studio lighting, soft drop shadow, clean composition, no readable text, ultra detailed, 8k, award-winning commercial quality
```

### 0.4 `[UI_STYLE]` — dashboard / app screen mockups

Project detail featured + gallery screens.

```text
clean abstract UI screen mockup, soft warm cream #ffedd5 to orange #f97316 gradient backdrop, crisp white interface cards with orange #f97316 charts and graphs, soft drop shadow, modern flat design with subtle depth, no readable text, ultra detailed, 8k, award-winning commercial quality
```

### 0.5 `[NEGATIVE]` — negative prompt (Midjourney / Flux / SD)

```text
text, letters, watermark, logo, signature, distorted faces, extra fingers, deformed hands, blurry, low quality, noisy, cluttered, jpeg artifacts, oversaturated, cartoonish, blue tones, purple, violet, cyan, teal, neon green, cold color grading, 3D render, 3D illustration, glassmorphism, frosted glass, translucent glass, glossy plastic, isometric, low-poly, plastic toy
```

> **Tool notes**
> - **Midjourney:** `--no [NEGATIVE]` use karein. Attractive results ke liye params: `--ar <ratio> --v 6.1 --style raw --stylize 300 --q 2`. Pasand aaye variant ko **Upscale** karein ya **Vary (Strong)** se refine karein.
> - **DALL·E / Ideogram:** negative prompt support nahi hai — prompt ke end me `flat 2D illustration, no 3D, no glass` (photo ke liye `realistic photo, no 3D render, no glass`) add karein.
> - **Text / logo:** AI reliable text nahi banata — screens par abstract UI shapes rakhein; text, logo aur headlines baad me Figma/Canva ya HTML me overlay karein.

### 0.6 Brand Palette (locked — `resources/views/layouts/app.blade.php` se)

| Token | Hex | Use |
| --- | --- | --- |
| Ink (dark bg) | `#0f172a` | Hero, CTA, footer, dark sections |
| Primary orange | `#f97316` | Main accent, glows, highlights |
| Primary dark | `#ea580c` | Gradients, hover states |
| Primary darker | `#c2410c` | Deep gradient ends |
| Orange light | `#ffedd5` | Soft highlights, rim light, light accents |
| Slate | `#334155` | Neutral shapes |
| Surface / Cloud | `#ffffff` / `#f8fafc` | Light section backgrounds |

> **Rule:** Sirf warm orange-amber palette use karein. Blue / violet / cyan / purple / green avoid karein — negative prompt me already blocked hain.

---

## 1. Page Map

| # | Page | Route | View | Images |
| --- | --- | --- | --- | --- |
| 1 | Home | `/` | `resources/views/home.blade.php` | hero x2, overview collage x3, project cards x3 (shared), CTA bg (optional) |
| 2 | About | `/about` | `resources/views/about.blade.php` | story x1, team portraits x4 |
| 3 | Services | `/services` | `resources/views/services/index.blade.php` | service icons x5 |
| 4 | Service details | `/services/{slug}` (x5) | `resources/views/services/*.blade.php` | feature image x1 per page |
| 5 | Projects | `/projects` | `resources/views/projects/index.blade.php` | project cards x5 (shared with Home) |
| 6 | Project details | `/projects/{slug}` (x5) | `resources/views/projects/project-*.blade.php` | featured x1 + gallery x3 per page |
| 7 | Testimonials | `/testimonials` | `resources/views/testimonials.blade.php` | client avatars x9 |
| 8 | Contact | `/contact` | `resources/views/contact.blade.php` | koi image slot nahi — optional illustration |
| 9 | 404 | fallback | `resources/views/errors/404.blade.php` | koi image slot nahi — optional illustration |
| 10 | Global / shared | — | `layouts/app.blade.php`, `partials/*` | OG image, footer pattern (optional) |

> Abhi har image slot `placehold.co` placeholder use kar raha hai. Generate hone ke baad `src` ko `{{ asset('images/...') }}` se replace karein; `alt`, `width` / `height`, `loading="lazy"` (hero ke alawa) aur hero par `fetchpriority="high"` views me already set hain.

---

## 2. Home page — `/` (`home.blade.php`)

### 2.1 Hero (REQ-001)

| File | Size | Ratio | Notes |
| --- | --- | --- | --- |
| `public/images/hero/hero-banner.webp` | 1920x1080 | 16:9 | Desktop hero card (`lg+` right column, 640x420 display, `object-cover`, eager + `fetchpriority="high"`) |
| `public/images/hero/hero-banner-mobile.webp` | 1080x1350 | 4:5 | Mobile hero variant (current view me hero visual `hidden lg:block` hai — mobile par add karein to ye use karein) |

**Desktop (16:9):**

```text
Cinematic wide tech illustration of a glowing digital horizon at dusk, flowing ribbons of orange-to-amber light sweeping across layered geometric mountains and a sleek city skyline silhouette, glowing data streams, floating embers and warm particles, dramatic rim lighting, rich gradient depth, deep slate-navy sky, centered sweeping composition with the brightest glow in the middle, safe for a 3:2 center crop, 16:9, [BASE_STYLE] --no [NEGATIVE]
```

**Mobile (4:5):**

```text
Cinematic vertical tech illustration of a glowing digital horizon at dusk, flowing ribbons of orange-to-amber light rising over layered geometric peaks and a city skyline silhouette, glowing data streams, floating embers and warm particles, dramatic rim lighting, rich gradient depth, deep slate-navy sky, centered subject, 4:5, [BASE_STYLE] --no [NEGATIVE]
```

### 2.2 "Who we are" overview collage (REQ-002)

| File | Size | Ratio | Slot |
| --- | --- | --- | --- |
| `public/images/home/overview-team.webp` | 1200x800 | 3:2 | Bada top image (2 columns) — engineers collaborating |
| `public/images/home/overview-office.webp` | 600x400 | 3:2 | Chhota tile — office |
| `public/images/home/overview-projects.webp` | 600x400 | 3:2 | Chhota tile — project showcase |

**Team (main):**

```text
Candid photo of a diverse team of software engineers collaborating around a shared desk with laptops and dual monitors, one engineer pointing at a dashboard on screen, bright modern office with plants and natural daylight, genuine smiles, shallow depth of field, warm natural color grading with subtle orange accents, [PHOTO_STYLE] --no [NEGATIVE]
```

**Office:**

```text
Interior photo of a modern technology company office, warm wood desks with monitors and laptops, orange accent wall, large windows with golden-hour daylight, indoor plants, clean inviting workspace, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

**Projects:**

```text
Close-up photo of a designer workspace with a laptop and tablet showing clean abstract orange dashboard layouts, warm desk lamp glow, notebook and coffee mug, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

### 2.3 Featured projects (REQ-004)

Home page ke 3 project cards (`Fintech Analytics Platform`, `Inventory Management System`, `Field Service Mobile App`) wahi files use karte hain jo `/projects` listing par hain — prompts **section 6** me.

### 2.4 CTA background (REQ-008) — optional shared asset

| File | Size | Ratio |
| --- | --- | --- |
| `public/images/cta/cta-bg.webp` | 1600x600 | 8:3 |

Current CTA block CSS gradient + dot pattern se banta hai. Agar image add karni ho to:

```text
Abstract dark gradient mesh with glowing embers and soft light streaks sweeping across, deep slate-navy #0f172a blending into burnt orange #c2410c, subtle flowing wave motion, wide banner composition, subtle low-contrast centre so text stays readable, 8:3, [BASE_STYLE] --no [NEGATIVE]
```

### 2.5 Sections without images

- **Why choose us / How we work / Stats:** SVG icons + CSS only.
- **Testimonials preview:** initials badges (`AK`, `DM`, `PN`) — koi photo nahi.

---

## 3. About page — `/about` (`about.blade.php`)

### 3.1 "Our story" image (REQ-011, REQ-012)

| File | Size | Ratio | Slot |
| --- | --- | --- | --- |
| `public/images/about/about-story.webp` | 1200x900 | 4:3 | Story section (right column, 640x480 display) |

```text
Warm candid photo of a small technology team of four standing together and talking in a bright modern office, one person holding a tablet, large windows with soft daylight, orange accent wall, authentic relaxed atmosphere, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

### 3.2 Team portraits (REQ-016, REQ-017)

Size: **800x800 (1:1)** · `public/images/team/team-1.webp` ... `team-4.webp` (display 400x400, `aspect-square object-cover`)

| File | Person | Role | Subject prompt |
| --- | --- | --- | --- |
| `team-1.webp` | A. Rahman | Lead Engineer — Web platforms & architecture | `confident South Asian man in his late 30s, short dark hair, light blue shirt` |
| `team-2.webp` | S. Ali | Project Manager — Planning, delivery & communication | `friendly South Asian woman in her early 30s, dark hair tied back, warm blazer` |
| `team-3.webp` | M. Chen | Solutions Architect — Custom software & integrations | `calm East Asian man in his 40s, glasses, navy shirt` |
| `team-4.webp` | N. Gomez | Support Lead — Maintenance & IT support | `approachable Latina woman in her early 30s, shoulder-length hair, cream blouse` |

**Prompt template:**

```text
Professional corporate headshot of [SUBJECT], friendly natural smile, dark slate-navy studio backdrop, soft warm key light, subtle orange rim light, sharp focus on face, business casual attire, centered composition, 1:1, [PHOTO_STYLE] --no [NEGATIVE]
```

> Real employees ke actual photos use karna better hai — AI headshots ko real staff ke naam ke saath use na karein; ye sirf placeholder ke liye hain.

### 3.3 Sections without images

- Mission & vision, core values (SVG icons), achievements stats band (CSS gradient), CTA (shared `cta-bg.webp` optional).

---

## 4. Services page — `/services` (`services/index.blade.php`)

Service icons · Size **800x800 (1:1)** · `public/images/services/icons/*.webp`

**Icon prefix (har prompt ke start me):**

```text
Bold gradient vector icon, layered flat shapes with rich depth, orange-to-amber gradient, deep slate-navy #0f172a background, bold clean silhouette, subtle warm glow and long soft shadow, single centered subject,
```

| # | File | Service | Subject prompt |
| --- | --- | --- | --- |
| 1 | `public/images/services/icons/web-development.webp` | Web Development | `browser window with code brackets and floating UI blocks` |
| 2 | `public/images/services/icons/custom-software-development.webp` | Custom Software Development | `dashboard panels with sliders, toggles and a gear` |
| 3 | `public/images/services/icons/mobile-app-development.webp` | Mobile App Development | `smartphone with floating app screens and a rocket` |
| 4 | `public/images/services/icons/cctv-security-solutions.webp` | CCTV & Security Solutions | `security camera with shield and signal waves` |
| 5 | `public/images/services/icons/it-solutions.webp` | IT Solutions | `server rack, cloud shape and wrench` |

Har prompt ke end me `[BASE_STYLE] --no [NEGATIVE]` add karein.

---

## 5. Service detail pages — `/services/{slug}` (`services/*.blade.php`)

Har detail page par ek **Featured image + description** slot hai (display 800x600, `object-cover`). Generate **1200x900 (4:3)** — ya 2x ke liye **1600x1200 (4:3)**.

### 5.1 Web Development — `/services/web-development`

- File: `public/images/services/feature/web-development.webp`
- Alt: `Developer working on a responsive website layout`

```text
Photo of a developer at a clean desk working on a responsive website layout on a large monitor with wireframe blocks and colour swatches, laptop and coffee mug nearby, bright modern studio office with warm orange ambient light, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

### 5.2 Custom Software Development — `/services/custom-software-development`

- File: `public/images/services/feature/custom-software-development.webp`
- Alt: `Team reviewing a custom software dashboard on screen`

```text
Photo of a small team of software engineers reviewing a custom software dashboard with charts and workflow panels on a wall-mounted screen, modern meeting room with warm orange accent lighting, one person pointing at the screen, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

### 5.3 Mobile App Development — `/services/mobile-app-development`

- File: `public/images/services/feature/mobile-app-development.webp`
- Alt: `Mobile app screens shown on a phone mock-up`

```text
Photo of a hand holding a modern smartphone showing a clean abstract mobile app interface with orange cards and a bottom navigation bar, blurred bright workspace in the background, warm studio lighting with orange accents, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

### 5.4 CCTV & Security Solutions — `/services/cctv-security-solutions`

- File: `public/images/services/feature/cctv-security-solutions.webp`
- Alt: `Security cameras monitoring a commercial building entrance`

```text
Photo of modern CCTV security cameras mounted at the entrance of a commercial building, one dome camera and one bullet camera in sharp focus, warm evening light with subtle orange glow, sleek modern facade softly blurred in the background, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

### 5.5 IT Solutions — `/services/it-solutions`

- File: `public/images/services/feature/it-solutions.webp`
- Alt: `Server rack and network equipment in an IT room`

```text
Photo of a neatly organised server rack with network switches and structured cabling in a clean IT room, warm amber status LEDs glowing, dark slate-navy cabinets, cinematic warm lighting, shallow depth of field, [PHOTO_STYLE] --no [NEGATIVE]
```

---

## 6. Projects listing page — `/projects` (`projects/index.blade.php`)

Project cards · Size **600x400 (3:2)** — generate **1200x800** · `public/images/projects/cards/project-1.webp` ... `project-5.webp`
(Yehi 5 cards `/projects` filter list me hain; pehle 3 Home page par bhi use hote hain.)

| # | File | Project (Category) | Prompt |
| --- | --- | --- | --- |
| 1 | `cards/project-1.webp` | Fintech Analytics Platform (Web Development) | `Laptop showing a fintech analytics dashboard with portfolio charts, line graphs and KPI cards, [CARD_STYLE] --no [NEGATIVE]` |
| 2 | `cards/project-2.webp` | Inventory Management System (Custom Software Development) | `Desktop monitor showing an inventory dashboard with stock level bars and product rows, [CARD_STYLE] --no [NEGATIVE]` |
| 3 | `cards/project-3.webp` | Field Service Mobile App (Mobile App Development) | `Smartphone showing a field service app with a job list, status badges and map pin, [CARD_STYLE] --no [NEGATIVE]` |
| 4 | `cards/project-4.webp` | Retail Security Rollout (CCTV & Security Solutions) | `Bright retail store aisle with ceiling-mounted CCTV cameras and a monitoring screen in the foreground, [CARD_STYLE] --no [NEGATIVE]` |
| 5 | `cards/project-5.webp` | Office IT Infrastructure Upgrade (IT Solutions) | `Modern office server rack with network switches and structured cabling, [CARD_STYLE] --no [NEGATIVE]` |

---

## 7. Project detail pages — `/projects/{slug}` (`projects/project-*.blade.php`)

Har project detail page par:
- **Featured image** — `featured.webp` (display 800x600)
- **Gallery** — 3 images `gallery-1.webp` ... `gallery-3.webp` (display 800x600)

Sabhi 4:3 — generate **1200x900 (4:3)** (ya 2x ke liye 1600x1200).
Folders: `public/images/projects/project-one/`, `project-two/`, `project-three/`, `project-four/`, `project-five/`

### 7.1 Project One — Fintech Analytics Platform

`/projects/project-one` · Client: Meridian Capital · Web Development

| File | Alt | Prompt |
| --- | --- | --- |
| `project-one/featured.webp` | Fintech analytics platform dashboard showing portfolio charts | `Clean UI mockup of a fintech analytics dashboard with portfolio performance charts, line graphs, KPI cards and a slim sidebar, [UI_STYLE] --no [NEGATIVE]` |
| `project-one/gallery-1.webp` | Portfolio dashboard with performance charts | `Sleek laptop mockup showing a portfolio dashboard with performance charts and donut graphs, [UI_STYLE] --no [NEGATIVE]` |
| `project-one/gallery-2.webp` | Client reporting view with filterable tables | `Tablet mockup showing a client reporting view with filterable tables and summary cards, [UI_STYLE] --no [NEGATIVE]` |
| `project-one/gallery-3.webp` | Dashboard shown on a mobile screen | `Smartphone mockup showing a mobile view of the analytics dashboard with chart cards, [UI_STYLE] --no [NEGATIVE]` |

### 7.2 Project Two — Inventory Management System

`/projects/project-two` · Client: Northline Retail · Custom Software Development

| File | Alt | Prompt |
| --- | --- | --- |
| `project-two/featured.webp` | Inventory management system showing stock levels by product | `Clean UI mockup of an inventory management dashboard with stock level bars, product rows and low-stock alert cards, [UI_STYLE] --no [NEGATIVE]` |
| `project-two/gallery-1.webp` | Stock levels by product and branch | `Desktop monitor mockup showing stock levels by product and branch with horizontal bar charts, [UI_STYLE] --no [NEGATIVE]` |
| `project-two/gallery-2.webp` | Purchase order screen with suggested reorder quantities | `Tablet mockup showing a purchase order screen with suggested reorder quantities and item rows, [UI_STYLE] --no [NEGATIVE]` |
| `project-two/gallery-3.webp` | Supplier records and delivery history | `Laptop mockup showing supplier records with a delivery history timeline and status tags, [UI_STYLE] --no [NEGATIVE]` |

### 7.3 Project Three — Field Service Mobile App

`/projects/project-three` · Client: Urbanline Facilities · Mobile App Development

| File | Alt | Prompt |
| --- | --- | --- |
| `project-three/featured.webp` | Field service app showing today's job list on a phone | `Smartphone mockup showing a field service app with today's job list, status badges and a route map, [UI_STYLE] --no [NEGATIVE]` |
| `project-three/gallery-1.webp` | Today's assigned jobs listed in the mobile app | `Close-up smartphone mockup showing today's assigned jobs listed as cards with status badges, [UI_STYLE] --no [NEGATIVE]` |
| `project-three/gallery-2.webp` | Job detail screen with photo evidence capture | `Smartphone mockup showing a job detail screen with checklist, camera button and photo evidence thumbnails, [UI_STYLE] --no [NEGATIVE]` |
| `project-three/gallery-3.webp` | Office dispatch view showing live engineer status | `Desktop monitor mockup showing an office dispatch dashboard with live engineer status pins on a map, [UI_STYLE] --no [NEGATIVE]` |

### 7.4 Project Four — Retail Security Rollout

`/projects/project-four` · Client: Broadway Stores · CCTV & Security Solutions

| File | Alt | Prompt |
| --- | --- | --- |
| `project-four/featured.webp` | CCTV cameras covering a retail shop floor and entrance | `Wide photo of a bright modern retail store interior with ceiling-mounted CCTV dome cameras covering the shop floor and entrance, neat shelves, warm lighting with subtle orange accents, [PHOTO_STYLE] --no [NEGATIVE]` |
| `project-four/gallery-1.webp` | Camera coverage across a retail shop floor | `High-angle photo looking across a retail shop floor from the ceiling, showing rows of dome security cameras, warm store lighting, [PHOTO_STYLE] --no [NEGATIVE]` |
| `project-four/gallery-2.webp` | Remote monitoring dashboard for all branches | `Photo of a security operations desk with a multi-screen monitoring dashboard showing several retail camera feeds, warm orange lamp glow on the desk, [PHOTO_STYLE] --no [NEGATIVE]` |
| `project-four/gallery-3.webp` | Access control panel at a staff entrance | `Close-up photo of a modern access control panel and card reader beside a staff entrance door, soft warm light, [PHOTO_STYLE] --no [NEGATIVE]` |

### 7.5 Project Five — Office IT Infrastructure Upgrade

`/projects/project-five` · IT Solutions · Duration: 3 weeks

| File | Alt | Prompt |
| --- | --- | --- |
| `project-five/featured.webp` | Network cabinet and server equipment after the office upgrade | `Photo of a tidy modern network cabinet with servers, switches and structured cabling in a bright office IT room, warm amber status LEDs, [PHOTO_STYLE] --no [NEGATIVE]` |
| `project-five/gallery-1.webp` | New network cabinet with structured cabling | `Close-up photo of a new network cabinet with neatly organised structured cabling and patch panels, warm lighting, [PHOTO_STYLE] --no [NEGATIVE]` |
| `project-five/gallery-2.webp` | Ceiling-mounted Wi-Fi access point in an office | `Photo of a ceiling-mounted Wi-Fi access point in a modern office, warm ambient lighting, softly blurred workspace below, [PHOTO_STYLE] --no [NEGATIVE]` |
| `project-five/gallery-3.webp` | Backup status dashboard showing successful jobs | `Photo of a laptop screen showing a backup status dashboard with green success indicators and progress bars, warm desk lighting, [PHOTO_STYLE] --no [NEGATIVE]` |

---

## 8. Testimonials page — `/testimonials` (`testimonials.blade.php`)

Client avatars · Size **400x400 (1:1)** (display 96x96 `rounded-full`) · `public/images/testimonials/avatar-1.webp` ... `avatar-9.webp`

**Prompt template:**

```text
Friendly casual headshot of [SUBJECT], soft studio lighting, warm cream #ffedd5 background, natural expression, centered composition, 1:1, [PHOTO_STYLE] --no [NEGATIVE]
```

| File | Client | Role / Company | Subject prompt |
| --- | --- | --- | --- |
| `avatar-1.webp` | James Ridgeway | Head of Operations, Meridian Capital | `man in his 50s, short greying hair, light shirt` |
| `avatar-2.webp` | Priya Anand | Supply Chain Manager, Northline Retail | `South Asian woman in her 30s, dark hair, smart casual top` |
| `avatar-3.webp` | Tom Okafor | Field Operations Lead, Urbanline Facilities | `Black man in his 30s, short hair, work polo shirt` |
| `avatar-4.webp` | Laura Mensah | Retail Operations Director, Broadway Stores | `Black woman in her 40s, natural hair, blazer` |
| `avatar-5.webp` | Daniel Sorensen | Managing Partner, Halden & Co. | `man in his 50s, neatly styled hair, dark suit jacket` |
| `avatar-6.webp` | Amara Chukwu | Marketing Director, Verdant Health | `Black woman in her 30s, curly hair, warm smile` |
| `avatar-7.webp` | Rachel Hutton | People Lead, Cobalt Logistics | `woman in her 30s, shoulder-length hair, light blouse` |
| `avatar-8.webp` | Sofia Nunes | Founder, Atelier Nine | `Southern European woman in her 40s, dark hair, creative casual wear` |
| `avatar-9.webp` | Imran Khalid | IT Manager, Beacon Education Trust | `South Asian man in his 40s, short hair, collared shirt` |

> Testimonial #8 (Ben Whitfield) me photo nahi hai (optional content omitted) — uske liye avatar ki zaroorat nahi.
> Demo site ke liye illustrative avatars theek hain; live site par real client photos ya initials use karein taaki koi real person ka bhram na ho.

---

## 9. Contact page — `/contact` (`contact.blade.php`)

Contact page par abhi koi `<img>` slot nahi hai (SVG icons + CSS). Optional illustration agar design me add karna ho:

| File | Size | Ratio |
| --- | --- | --- |
| `public/images/contact/contact-illustration.webp` | 1000x1000 | 1:1 |

```text
Vibrant flat vector illustration of a location pin, envelope and phone arranged in a layered composition above a stylized glowing world map with curved connection arcs, orange-to-amber gradient, deep slate-navy background, warm glow accents, clean modern composition, [BASE_STYLE] --no [NEGATIVE]
```

---

## 10. 404 page — `errors/404.blade.php`

404 page par bhi koi image slot nahi hai. Optional illustration:

| File | Size | Ratio |
| --- | --- | --- |
| `public/images/errors/404-illustration.webp` | 800x800 | 1:1 |

```text
Bold flat vector illustration of a friendly disconnected plug and a compass with a broken path, glowing orange-amber light accents, deep slate-navy background, layered geometric shapes, clean centered composition, 1:1, [BASE_STYLE] --no [NEGATIVE]
```

---

## 11. Global / shared assets — all pages

| File | Size | Ratio | Use |
| --- | --- | --- | --- |
| `public/images/og/og-image.webp` | 1200x630 | 16:9 | Social share image — `layouts/app.blade.php` me `og:image` (abhi `logo.dark.png` hai) |
| `public/images/footer/footer-pattern.webp` | 1600x400 | 4:1 | Optional — footer background pattern |
| `public/images/logo.dark.png`, `logo.light.png` | — | — | Existing brand logo — generate na karein |
| `public/images/icons/*` | — | — | Existing favicons / PWA icons — generate na karein |

**OG image:**

```text
Premium abstract tech background, bold flowing orange-amber gradient waves over deep slate-navy #0f172a, glowing light streaks, floating particles, layered geometric shapes, negative space on the left, no text, 16:9, [BASE_STYLE] --no [NEGATIVE]
```

> Logo + headline OG image me **Figma/Canva se overlay** karein — AI text reliably generate nahi karta.

**Footer pattern (optional):**

```text
Subtle repeating geometric circuit pattern, very dark slate-navy #0f172a, faint orange lines, low contrast, tileable texture, 4:1, [BASE_STYLE] --no [NEGATIVE]
```

---

## 12. Folder Structure (page-wise)

```text
public/images/
├── logo.dark.png / logo.light.png          # existing
├── icons/                                  # existing favicons / PWA icons
├── hero/                                   # Home
│   ├── hero-banner.webp
│   └── hero-banner-mobile.webp
├── home/                                   # Home
│   ├── overview-team.webp
│   ├── overview-office.webp
│   └── overview-projects.webp
├── about/                                  # About
│   └── about-story.webp
├── team/                                   # About -> team
│   ├── team-1.webp ... team-4.webp
├── services/
│   ├── icons/                              # /services
│   │   ├── web-development.webp
│   │   ├── custom-software-development.webp
│   │   ├── mobile-app-development.webp
│   │   ├── cctv-security-solutions.webp
│   │   └── it-solutions.webp
│   └── feature/                            # /services/{slug}
│       ├── web-development.webp
│       ├── custom-software-development.webp
│       ├── mobile-app-development.webp
│       ├── cctv-security-solutions.webp
│       └── it-solutions.webp
├── projects/
│   ├── cards/                              # /projects + Home (first 3)
│   │   ├── project-1.webp ... project-5.webp
│   ├── project-one/                        # /projects/project-one
│   │   ├── featured.webp
│   │   └── gallery-1.webp ... gallery-3.webp
│   ├── project-two/ ...
│   ├── project-three/ ...
│   ├── project-four/ ...
│   └── project-five/ ...
├── testimonials/                           # /testimonials
│   └── avatar-1.webp ... avatar-9.webp
├── cta/                                    # optional shared
│   └── cta-bg.webp
├── contact/                                # optional
│   └── contact-illustration.webp
├── errors/                                 # optional
│   └── 404-illustration.webp
├── og/
│   └── og-image.webp
└── footer/
    └── footer-pattern.webp
```

---

## 13. Optimization Checklist

- [ ] Har image website theme se match kare — orange `#f97316` / amber `#ea580c` on ink `#0f172a`; blue / violet / cyan / glass / 3D nahi.
- [ ] Sabhi images **WebP** me convert karein (Squoosh / TinyPNG).
- [ ] Size targets: hero `< 200 KB`, icons `< 80 KB`, cards / feature `< 150 KB`, avatars `< 30 KB`.
- [ ] Views me `placehold.co` URLs ko `{{ asset('images/...') }}` se replace karein (`width` / `height` / `alt` already set hain).
- [ ] Hero image: `loading="eager"` + `fetchpriority="high"`; baaki sab images `loading="lazy" decoding="async"`.
- [ ] Blade ke `alt` text update karein agar subject badle — current alts image content se match karte hain.
- [ ] Text / headings **HTML me** rakhein, image ke andar nahi.
- [ ] Har image ke liye `width` aur `height` attributes set rakhein (CLS avoid karne ke liye).
- [ ] Cache-busting ke liye `asset('images/...')` use karein.
