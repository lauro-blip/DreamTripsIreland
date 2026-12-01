# Dream Trips Ireland — Reference Design Audit

**Reference:** https://dreamtripsireland.com/ (WordPress + Elementor / Elementor Pro, Hello Elementor theme, ElementsKit mega-menu, Ninja Forms, CookieYes banner)
**Audited:** 2026-12-01, headless Chrome (Playwright), viewports 1440 / 1280 / 768 / 390 / 360.
**Evidence:** `docs/reference/screenshots/` (full-page PNGs) and `docs/reference/audit/*.json` (computed styles per section: position, height, background, padding, container width, every heading's font/size/line-height/weight/colour/letter-spacing, button styles, image sizes).

> Status legend for the checklist at the end: `Not started` → `In progress` → `Implemented` → `Visually checked` → `Approved`.

---

## 0. Screenshot index

| File | What |
|---|---|
| `home-{1440,1280,768,390,360}.png` | Full homepage, animations forced visible, lazy images loaded |
| `home-*-fold.png` | First viewport exactly as a new visitor sees it (incl. cookie banner) |
| `menu-coach-tours-1440.png`, `menu-travel-styles-1440.png`, `menu-about-us-1440.png` | Mega-menu dropdowns on hover |
| `sticky-scrolled-1440.png` | Sticky header + fixed bottom CTA bar after scrolling |
| `modal-enquire-1440.png` | "ENQUIRE" header modal (`#save-1000-quote`) |
| `modal-free-quote-1440.png` | "GET A FREE QUOTE" modal (`#instant-quote-popup`) |
| `modal-ask-question-1440.png`, `modal-package-quote-1440.png` | Category card modals (`#self-drive-popup` etc.) |
| `hero-quiz-step2-1440.png` | Hero quiz after choosing "Ireland" |
| `package-wild-atlantic-way-{1440,390}.png` | Package detail template (`/package/<slug>/`) |
| `<slug>-{1440,390}.png` | Internal pages (about, contact, self-drive, private-escorted, coach-tours, solo, group, women, seniors, legal, faqs, blogs, thank-you, 404 …) |

---

## 1. Design tokens (measured)

### Colours
| Token | Value | Used for |
|---|---|---|
| `orange` | `#FF9E0D` (rgb 255,158,13) | Primary CTA fill, eyebrow labels, accent headline line, stars, carousel arrows |
| `orange-alt` | `#FFB000` / `#EEB72B` | Outline borders on "Ask Us A Question", hero review pill |
| `orange-deep` | `#E65C00` | Form frame border in modals/package enquiry form |
| `green-900` | `#11311C` (rgb 17,49,28) | "Choose your Irish experience" bg, package cards, testimonial bg, footer, sticky nav |
| `green-800` | `#154426` | Trust bar, mega-menu headings |
| `green-700` | `#046141` | Why-choose icon circles, blog category text |
| `navy-950` | `#001C25` | Section headings (dark), footer bottom bar, package page background, top bar on inner pages |
| `ink` | `#181818` | Body headings on light bg |
| `beige` | `#ECE8DF` | Featured packages bg, FAQ items |
| `cream` | `#F8F7F3` / `#F4F3EE` | FAQ section, "Discover the best" section |
| `mint` | `#EAF8F1` | "Doing it yourself" column, group payments bg, mega-menu panel |
| `grey-text` | `#7A7A7A` | Intro paragraph (Source Sans 3) |
| `white` | `#FFFFFF` | |

### Typography
| Role | Family | Desktop | Mobile (390) |
|---|---|---|---|
| H1 hero | **Lora** 800, uppercase, ls 3px | 56/56 | 32/32 |
| Section title (caps) | Lora 800, uppercase, ls 2px | 48/45 | 32/30 |
| Package-row title | Lora 500, ls 2px | 50/50 | 32/32 |
| Intro H2 | Lora 700, ls 2px | 42/44 | 32/38.4 |
| Card title | Lora 700, ls 1px | 26/31.2 | 22/26.4 |
| Price | Lora 700 | 30/30 | |
| Eyebrow | **Manrope** 700, uppercase, ls 2px, orange | 14–16 | 14 |
| Body / UI | Manrope 400 | 16–18 / 24–27 | |
| Intro paragraph | **Source Sans 3** 400, `#7A7A7A` | 18/27 | |
| Buttons | Manrope 600–700, uppercase | 14–16 | |
| Header nav / mega menu | **Inter** / Inter Tight 400–600 | 18 | |
| Footer headings | Arial/Helvetica 700 | 22 | |
| Package detail page | Montserrat + Arial/Helvetica | | |

Fonts are Google Fonts (all OFL) → will be self-hosted with `font-display: swap`.

### Shape & spacing
- Buttons: **square corners** (radius 0) almost everywhere; padding 12×15 (cards) / 12×24 (category cards) / 20×30 (primary); the header ENQUIRE is an outline button (1px white, 10×40). On inner pages ENQUIRE is a **pill**, filled orange.
- Containers: outer 1390px (`e-con-boxed`, 60px side padding → 1320 content) and 1140px for narrow sections. Mobile side padding 15px.
- Cards: package & category cards radius 0; Why-Choose / Featured-destination / testimonial cards radius ~6–8px with 1px light border.
- Section vertical rhythm ≈ 90–100px desktop, 45–60px mobile.

---

## 2. Global components

### 2.1 Header (homepage — transparent over hero)
- **Top bar** (58px): phone icon + `+1 866-217-6803` │ mail icon + `info@dreamtripsireland.com` (Manrope 16, white); right: `ENQUIRE` outline button → opens modal `#save-1000-quote`.
- **Nav row** (79px): logo left (≈135×50, shamrock + "Dream Trips Ireland" wordmark); menu right: Home · Self Drive · Chauffeur Driven · Coach Tours ▾ · Travel Styles ▾ · About Us ▾ · Contact Us. Inter 18 white; hover/active orange.
- **Mega menus**:
  - *Coach Tours*: mint panel; left = big image card "Coach Tours" + text + orange `COACH TOURS` button; right = 3 image rows (Small Group, Large Group, New Coach Tours).
  - *Travel Styles*: 4 image rows (Small Group Tour, Group Tour, Tours for Women, Tours for Seniors).
  - *About Us*: white 2×2 grid (About Us, Testimonials, Meet The Team, Terms and Conditions) with thumbnails.
- **Sticky on scroll**: top bar hides, nav row gets solid `green-900`.
- **Inner pages**: top bar solid `navy-950`, nav row solid `green-900`, ENQUIRE is a filled orange pill.
- **Mobile (<1025)**: hamburger (orange outlined square) top-left over hero; off-canvas menu.

### 2.2 Fixed bottom CTA bar (appears after scroll, desktop)
Light grey bar: "Consult with Our Ireland Experts" · `+1 866-217-6803` · orange `REQUEST A QUOTE →`.

### 2.3 Cookie banner (CookieYes) + floating cookie-settings button bottom-left.

### 2.4 Footer
- `green-900` band, 3 columns: **Call Now** / **Email** / **Address** · **Quick Links** (Home, Solo Tours, Group Tours, Tours for Women, Tours for Seniors, About Us) · logo + mission blurb.
- Bottom bar `navy-950`: "© 2026 Dream Trips Ireland. All rights reserved" (+ social icons on inner pages).

### 2.5 Modals (all lead forms open in modals; links are `href="#"` + `data-popup-target`)
| Trigger | Modal | Form fields |
|---|---|---|
| Header ENQUIRE | "SAVE $1000 ON YOUR NEXT IRELAND TRIP" | name, email, phone, travel style, Scotland/Ireland, season, group size (1–20+), nights (1–21) |
| GET A FREE QUOTE / GET INSTANT QUOTE / GET FREE QUOTE | "GET A QUOTE — FILL OUT THIS FORM — SAVE UP TO 37% ON YOUR IRELAND TRIP" | first/last name, email, country code + phone, travel style, preferred date, Scotland/Ireland, season, group size, nights, special request, consent ✔ |
| Category cards: GET A QUOTE / Ask Us A Question | "SELF DRIVE TOURS — YOUR IDEAL SELF-DRIVE HOLIDAY" (per category) | as above, group size, nights, consent |
White rounded modal (radius ~24), orange pill label, 2-line title with orange highlight, form framed by 10px `orange-deep` border, grey inputs, dark `Submit`.

---

## 3. Homepage — sections in original order (1440 measurements)

| # | Section | y / height | Background | Content & layout |
|---|---|---|---|---|
| 1 | **Hero** | 0 / ~867 | Photo `moher.webp` (Cliffs of Moher, dusk) + dark overlay | Review pill "★★★★★ Excellent • 213+ Reviews on Google"; H1 "DISCOVER THE BEST VALUE" (white) / "VACATION TO IRELAND" (orange); "Explore 100s Of Deals Today"; **white quiz card** (720px): "Would you like to visit Scotland or Ireland?" with two flag tiles → step 2 "What time of year…? Spring/Summer/Autumn/Winter" → … ; micro-trust row: 🔒 Zero Obligation · 100% Free · 24hr Response |
| 2 | **Trust bar** | 744 / 123 | `green-800` | 4 items, orange line icons + Lora title + Manrope sub: Prioritizing Your Safety / Local Travel Experts (or Certified Guides) / 15+ Years Experience "Since 2010" / 24/7 Support. Carousel with bullets on mobile |
| 3 | **Why book with Dream Trips Ireland** | 867 / 1030 | white with faint watercolour texture | 2 cols: left tall photo (Dublin quays at sunset, 630×1250); right eyebrow + H2 "Ireland Getaways," / "Vacation Packages & Tours" (orange) + 2 paragraphs + 3 icon features (Irish-Owned Since 2010; 100% Customizable Itineraries; 7 Days a Week Support) separated by hairlines + `GET A FREE QUOTE` |
| 4 | **Choose your Irish experience** | 1897 / 970 | `green-900` + subtle pattern | Title + sub; 3 cards (Self Drive Trips / Coach Tours / Chauffeur Driven): photo with gradient, round orange icon + Lora title + tagline overlaid; body text, "More Info →", `GET A QUOTE` (filled) + `Ask Us A Question` (outline) |
| 5 | **Featured packages** intro | 2866 / 223 | `beige` | "FEATURED PACKAGES" + sub |
| 6 | **Self-Drive Tours Packages** | 3090 / 1161 | `beige` | Left: eyebrow "DRIVE IRELAND YOUR WAY" + Lora 50 title + text; right: 3 counters (15+ Popular Routes, 5-star Handpicked Stays, 100% Customizable); orange hairline; **carousel** 3-up of package cards (6 items, round orange arrows, dash pagination) |
| 7 | **Chauffeur Driven Packages** | white | same structure, "LUXURY. COMFORT. EFFORTLESS.", counters 15+ Private Tours / 5-star Luxury Stays / 100% |
| 8 | **Coach Tours Packages** | beige | "GUIDED. COMFORTABLE. MEMORABLE.", counters 20+ Tour Options / 5-star Quality Hotels / 98% Guest Satisfaction |
| 9 | **Why choose us** | white | eyebrow "THE DREAM TRIPS DIFFERENCE"; 4 bordered cards, green circle icons (7 Days a Week Support, Customizable Itineraries, Safety-First Approach, Experienced Local Guides); `GET INSTANT QUOTE` |
| 10 | **A lifetime experience** | dark→light grey gradient (photo overlay) | "A LIFETIME EXPERIENCE." + italic orange "Fulfill Your Bucket List"; 4 translucent stat tiles with animated counters: 214 Irish Locations / 149 Private Tours / 12 Personal Advisors / 7 Days Support; `GET FREE QUOTE` |
| 11 | **What makes traveling with us so easy** | cream intro, then 50/50 split | Left (`green-900` over group photo): "✓ 213+ Satisfied Travelers / With DreamTripsIreland", 4 ✔ rows (Expert Planning, Insider Access, Transparent Pricing, Total Flexibility), `START YOUR JOURNEY NOW →`; Right (mint): "Common DIY Challenges / Doing it **Yourself**", 4 ✖ rows, dark `LET US HANDLE IT INSTEAD →` |
| 12 | **FAQ** | cream | 6 accordion items on beige (first open, question turns orange): different from others? / customize? / included? / how far in advance? / group or private? / safe? |
| 13 | **What our travelers say** | `green-900` | "★★★★★ Excellent • 213+ Reviews on Google"; 3 cards (orange quote mark, Google G, stars, italic text, avatar + name + relative date) — Lisa Rochell-Kirk, Julian Mchalffey, Fred Farley |
| 14 | **3 easy steps to book** | white | 3 dark green cards with big "01/02/03" (olive), white icon, Lora title, text; hover lift; carousel on mobile; `START YOUR IRELAND DREAM TRIP` |
| 15 | **Discover the best of Ireland** | cream | Bento grid: big Cliffs of Moher (left, tall) + Wild Atlantic Way + Giant's Causeway (right stacked), then 3 across (Ring of Kerry, Ashford Castle, Loughcrew Cairns); dark bottom gradient, orange region label + Lora title; radius ~8 |
| 16 | **Easy group payments** | mint | Title (2 lines) + text; 4 cards, first one dark green ("No More Payment Headaches"), others white with orange line icons; `Get Quote Now!` |
| 17 | **We are featured in** | `green-900` | Infinite logo marquee (white logos: Go Asian Tours, HenIt.ie, Go Iceland Tours, GoScottish Tours, GoRailTravel, Go Italy Trips, …) |
| 18 | **Explore our travel guide** | light grey | Blog carousel 3-up: image, category + date, Lora title, "Read More →" |
| 19 | **Footer** | see 2.4 | |

### Responsive behaviour (390 / 360)
- Hero H1 32px, 4 lines; quiz card full width; nav = hamburger only (logo not visible in hero on mobile — **to confirm whether to replicate**).
- Trust bar becomes swipe carousel with dash bullets; all multi-column grids → 1 column; package carousels show 1 card; counters wrap 2+1.
- Tablet 768: 2-up carousels, 2-column card grids.

---

## 4. Package card (homepage carousels)
- Width ≈ 424px (3-up in 1320), image ≈ 424×245 with bottom fade into `green-900`; orange 5-star badge top-right.
- Title Lora 26 white capitalized; price row: struck "From $799" (Manrope 14) · "From" + **$699** (Lora 30) · discount chip "13% OFF" (olive bg, orange text).
- Hairline; "PACKAGE INCLUSIONS:" (Manrope 15, ls 1.2, uppercase); 4 items with orange shamrock bullets; buttons `GET A QUOTE` (filled) + `MORE INFO` (outline white), equal width.
- Inclusions per category: Self-drive = Rental Car With Insurance / Explore at Your Pace / Boutique Accommodations / 7 Days a Week Support. Chauffeur = Expert Local Guide / Dedicated Local Driver / Boutique Accommodations / 7 Days a Week Support. Coach = Expert Local Guide / Coach transport & luggage service / Curated sightseeing & free time / 7 Days a Week Support.

### Homepage packages (18, URLs `/package/<slug>/`)
- **Self-drive:** Wild Atlantic Way ($1399→$1299), The Full Circle ($1699→$1599), Southern Loop ($799→$699), Short Break Away ($311→**$445** ⚠), Relaxed Pace ($1199→$999), Live In Luxury ($989→**$1178** ⚠)
- **Chauffeur:** The Full Circle ($4999→$4100), Southern Loop ($1999→$1930), Wild Atlantic Way ($4299→$4100), Short Break Away ($549→**$624** ⚠), Live In Luxury ($1399→**$1566** ⚠), Ireland's Spiritual Tour ($1849→$1700)
- **Coach:** Full Loop Ireland ($5255→$4248), Southern Loop Ireland ($4,248→$3,791), Southern Ireland ($4,298→$3,799), Best Of Ireland South ($2000→$1434), Irish Legends Tour ($1899→$1805), Irish Heritage And Dromoland Castle ($2999→$2120)

⚠ = "was" price lower than "now" price on the live site (data error; no discount chip shown).

## 5. Package detail template (`/package/wild-atlantic-way/`)
Different, older visual style: `navy-950` page bg; hero photo with title (Arial 48 white), pin icon, white "4.8 ★★★★★ Google Customer Reviews" box; stacked white rounded panels (radius ~16): **Package Includes** (mint "SPECIAL OFFER" box: What to expect list + orange rosette price badge + green `Check Availability`) → **Detailed Itinerary** (intro, large rounded image, price) → accordions (**Tour Highlights** open, **Overnights**, **Map** orange bars) → **Enquire Now!** (full quote form in orange frame) → **What Our Customers Are Saying** (Google 4.8 / 105 reviews + testimonial carousel) → footer.

## 6. Internal page templates
| Template | Pages | Structure |
|---|---|---|
| **Category landing** | Self Drive, Chauffeur Driven (`/private-escorted/`), Coach Tours | Split hero (copy + quiz card) → stats bar → intro image+text → "Choose Your Irish Experience" 3-col package grid (9 cards) → "Can't find the perfect … tour?" CTA band → Why Choose Us → Testimonials → Seamless Booking & Easy Payments → "Start Planning Your Dream Ireland Adventure" band → footer |
| **Travel-style landing** | Solo, Women, Seniors, Group | Hero with survey card → "Why … choose" feature cards → orange/green offer bands → tour style cards → long-form content → package grids with price ribbons → destination tiles → special-offer countdown → "Forge your own path" blog cards |
| **About Us** | `/about-us/` | Dark hero + quiz → trust icons → testimonial strip → story text + "Welcome to the best travel deals" → "Why choose Dream Trip Ireland?" image card → testimonials → travel guide → icon band → reviews → footer |
| **Contact Us** | `/contact-us/` | Hero + quiz → Contact Information cards (email, phone, location) beside form → Google Map → footer |
| **Legal / utility** | Terms, Privacy, Thank-you, FAQs, Blogs, 404 | see screenshots |

## 7. Live-site issues found (not to be copied blindly)
1. `/get-quote/` renders empty (footer only); `/self-drive-wild-atlantic-way/` and other legacy pages print raw `[vc_column …]` shortcodes. The sitemap holds **175 URLs** incl. test/legacy pages (`/test/`, `/self-drive-test/`, `/solo-tours-test/`, `/why-should-you-chose-ireland-chapter-1sssss/`, many duplicate Scotland/Britain itineraries).
2. Four packages show a "was" price lower than the current price.
3. Review count is inconsistent: "213+ Reviews on Google" (home) vs "4.8 / 105 Reviews" (package pages).
4. Package-page testimonials (Megan White, Christopher Wilson, Sarah Brown, Laura Martinez, Andrew Thompson) look like template placeholders, not the real Google reviews used on the homepage.
5. Footer address is truncated: "Kilroys House, Patrick Street, Mullingar, Co."
6. Mobile hero hides the logo.
7. Site sells **Scotland/Britain** tours too (hero quiz asks "Scotland or Ireland?"; many Scotland pages).
8. Consent wording differs between forms (and from the wording mandated in the brief).
9. Unverified statistics: 214 Irish Locations, 149 Private Tours, 12 Personal Advisors, 98% Guest Satisfaction, 15+/20+ counters, "Save up to 37%", "Save $1000".

---

## 8. Implementation checklist

| Area | Status |
|---|---|
| Design tokens (colour/type/spacing) | Not started |
| Header + top bar + sticky state | Not started |
| Mega menus (Coach Tours, Travel Styles, About Us) | Not started |
| Mobile off-canvas menu | Not started |
| Fixed bottom CTA bar | Not started |
| Cookie banner | Not started |
| Footer | Not started |
| Quote / enquiry modals (3 variants) | Not started |
| Home 1 Hero + quiz | Not started |
| Home 2 Trust bar | Not started |
| Home 3 Why book | Not started |
| Home 4 Choose your Irish experience | Not started |
| Home 5–8 Featured packages ×3 carousels | Not started |
| Home 9 Why choose us | Not started |
| Home 10 Lifetime experience counters | Not started |
| Home 11 With us vs Doing it yourself | Not started |
| Home 12 FAQ accordion | Not started |
| Home 13 Testimonials | Not started |
| Home 14 3 easy steps | Not started |
| Home 15 Discover the best of Ireland grid | Not started |
| Home 16 Easy group payments | Not started |
| Home 17 Featured-in logo marquee | Not started |
| Home 18 Travel guide carousel | Not started |
| Package detail template | Not started |
| Category landing template ×3 | Not started |
| Travel-style landing template ×4 | Not started |
| About / Contact / Legal / Thank-you / 404 / Blog | Not started |
| Responsive pass 1440/1280/768/390/360 | Not started |
| Visual QA pass 1 | Not started |
| Visual QA pass 2 | Not started |
