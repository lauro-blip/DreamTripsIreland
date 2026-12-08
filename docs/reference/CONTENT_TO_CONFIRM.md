# Content to confirm before launch

The rebuild copies the live site's content as-is. Anything that looked unverifiable, inconsistent or legally sensitive is either **kept but configurable** or **left out**, as listed below. Each item says where to change it.

Legend: ✅ needs only a yes/no · ✏️ needs the correct value · ⚠️ legal/compliance

## 1. Business identity and compliance
| # | Item | Current state | Where |
|---|---|---|---|
| 1 | ⚠️ **Legal company name** used in the SMS/Terms consent text | Placeholder "Dream Trips Ireland" | Admin → Site settings → Legal company name |
| 2 | ✏️ Registered address | Live footer is truncated ("…Mullingar, Co."); full address used: *Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW, Ireland* | Site settings → Address |
| 3 | ⚠️ Privacy Policy and Terms | Copied from the live site (tracking links and an old email address cleaned up). The Privacy Policy still names another website (www.goirishtours.com). Have them reviewed, especially for SMS consent, GoHighLevel and cookie use | Admin → Pages |
| 4 | ✏️ Social media URLs | The live footer shows Facebook/Instagram icons **with no links**; reproduced the same way (icons shown, not clickable). Entering a URL makes the icon a link | Site settings |
| 5 | ✏️ Toll-free number on Group Payment | Live shows "Toll Free Number 1-800-686-5645", different from the main number. The site phone (+1 866-217-6803) is shown instead | `blocks/info/group_payment.blade.php`; Site settings → Phone |
| 6 | ⚠️ reCAPTCHA keys | Google **test** keys locally. Production rejects all submissions until real v2 checkbox keys are set | `.env` or Site settings |

## 2. Numbers and claims (unverified on the live site)
| # | Claim | Current state |
|---|---|---|
| 7 | ✏️ Review counts are inconsistent: "213+ Reviews on Google" (home hero), "105 reviews" (Google rating widget), "410 / 391 reviews" (style pages), "456 reviews" (Trustpilot widget) | Hero pill and testimonials summary keep "213+" as on live; rating widgets use Site settings → Google rating (4.8) / count (105). Set all to the **current Google figure** |
| 8 | ✏️ Homepage "A Lifetime Experience" counters: 214 Irish Locations, 149 Private Tours, 12 Personal Advisors, 7 Days Support | Kept as on live (Admin → Pages → Home → Lifetime) |
| 9 | ✏️ Landing-page stats strip (e.g. 20+ Tour Options, 5-star Quality Hotels, 98% Guest Satisfaction), "15+ Years Experience / Since 2010" | Kept as on live (Pages → each landing page) |
| 10 | ✏️ Offers: "Save up to 37%", "Save $1000", "Get $1,000 off", "50% off for group organisers of 6+", "Only 25 spots left", "Book by December 22nd" | Kept as on live. Confirm they are current and honoured |
| 11 | ✏️ Countdown timers ("Special offers", "Last chance") | Without a real deadline, live restarts the countdown daily (a fake-urgency risk under consumer law). Ours counts to the end of the current day unless a **deadline** is entered on the block. Enter a real end date or remove |
| 12 | ✅ Urgency badges "25 people booked today", "Only 12 hours left", "Deal ends today", "Prices go up in 1 day" | **Left out.** They appear to be static text, not live data |
| 13 | ✅ "We are featured in" logo marquee | Kept as on live, but the logos look like sister/partner brands rather than press coverage. Confirm, or retitle (e.g. "Our partners") |

## 3. Prices
| # | Item | Current state |
|---|---|---|
| 14 | ✏️ Four packages show a "was" price **lower** than the current price on live: Short Break Away self-drive ($311 → $445), Live in Luxury self-drive ($989 → $1178), Short Break Away chauffeur ($549 → $624), Live in Luxury chauffeur ($1399 → $1566) | Current price shown; struck-through price **hidden** (`show_original_price` off) until corrected in Admin → Packages |
| 15 | ✏️ Page-specific card prices that differ from the package record | Solo page: Short Break Away shown as $699 → $549 (package record: $445). Coach cards on Solo show "was" $3360 / $1409 / $1730 (records: $3299 / $1200 / $1599). Copied from live as **per-card overrides** in the page content. Decide the true price and remove the overrides |
| 16 | ✏️ Package card inclusions | The extracted inclusions were unreliable; cards use the category's standard list (Admin → Tour categories). Override per package if needed |

## 4. Reviews and testimonials
| # | Item | Current state |
|---|---|---|
| 17 | ⚠️ Generic reviews on live package/landing pages and About Us ("Megan White", "Christopher Wilson", "Sarah Brown", "Michael Johnson", "Emily Davis", "John Smith", …) look like template placeholders | **Not shown.** Only testimonials marked *verified* appear. Seeded: the 3 Google reviews from the homepage plus 8 named reviews from the live Testimonials page, marked verified on the assumption they are real Google reviews. **Confirm against the Google Business Profile** |
| 18 | ✅ Blogs page reviews (Laura King, Stacy Pettijohn, Trace Nickels, 2022) | Could not be verified; the block shows verified testimonials instead |
| 19 | ✅ Trustpilot widget ("Excellent, based on 456 reviews"), which renders empty on live | Replaced by the verified Google-review strip |
| 20 | ✅ Hero quote on style pages (Katie Lombardi etc.) | Kept as on live. Confirm they are real customer quotes |

## 5. Content and structure differences (intentional)
| # | Item | Note |
|---|---|---|
| 21 | `/tours/` | Live 301-redirects to `/tours-for-seniors/` (probably accidental); mirrored. A full package listing exists at `/all-tours/` (not linked) if you want `/tours/` to become a real listing |
| 22 | `/blogs/` | Rebuilt as the live content page; the complete post archive is at `/blog-archive/` |
| 23 | Legacy and test pages (about 175 URLs on live, incl. `/test/`, `/self-drive-test/`, `/solo-tours-test/`, Scotland/Britain itineraries, broken shortcode pages, an empty `/get-quote/`) | Not rebuilt (core page set agreed). `/get-quote/` and `/contact/` redirect to Contact. Map any that get traffic (SEO_CHECKLIST) |
| 24 | Scotland | Kept: the quiz and forms still offer Scotland |
| 25 | Download "Free Travel Magazines" | The live button has no file; ours opens the enquiry form unless a PDF path is set (Site settings → Magazine PDF) |
| 26 | Group Payment icons | Two icon circles are empty on live (their icon font fails to load); reproduced empty. Supply icons or approve removal |
| 27 | Consent wording | Live forms use different wording; all forms now use the single mandated text (FORMS_AND_TRACKING) |
| 28 | Form fields | Forms keep the live look but use the agreed field set. ✏️ Confirm the wording of the "Are you getting a second quote?" options (`config/forms.php`) |
| 29 | Link text "More Info" / "Read More" | Copied from live; costs a few Lighthouse SEO points. Consider descriptive labels |
| 30 | Images | See IMAGE_CREDITS.md (Content Pool, maps, avatars) |

## 6. Visual differences that remain
The QA measurements are in the final report. Known remaining deltas:
- **Testimonials page:** +18% height at desktop, because verified Google reviews are shown where live has mostly empty Trustpilot widgets.
- **Group Payment** (+22%) and **Blogs** (+11%) at 390px: phone layouts stack more content than live.
- **Lighthouse performance:** below the 90 target on this development machine (see final report). Verify on the production host.

## 7. Deliberate changes requested by the client
- **Homepage hero quiz (2026-12-01):**
  - "Explore 100s of Deals Today" is now the heading inside the quiz box, instead of a line under the hero title.
  - "Zero Obligation", "100% Free" and "24hr Response" sit at the bottom of the quiz box (`hero.quiz_points`). The hero no longer has an icon list under the quiz.
  - The date and dropdown steps have no Next button: they advance when a value is picked, and keyboard users press Enter.
  - The same applies to the coach sub-pages that use the homepage-style hero.
- **Homepage-style hero spacing (2026-12-01):** the gap between the menu and the review pill is about 68px at desktop and tablet and 59px on phones. On the live site it is about 20px. The hero top padding is 205px at desktop (live 147px), 140px on tablet and 130px on phones.
- **Popup forms (2026-12-02):** redesigned after the GoAustriaTours popup (cream card, accent rule, small label, serif headline, white fields, one button). Fields: first and last name, email, country code and phone, preferred date, **how do you prefer to travel**, **how many nights**, **how many people**, **budget per person**, notes, consent, captcha. The old "Scotland or Ireland?", "When do you want to travel?" and "second quote" dropdowns and the "US & Canada phone format" line are not in the popup. Popup titles and labels are unchanged. **Confirm the budget choices** (`1k pp`, `2k pp`, `3k pp`, the same values the hero quiz uses) are the bands you want for a per-person budget.
- **Button tracking (2026-12-02):** each popup enquiry records the button that opened it and sends a `button: <location> - <text>` tag to GoHighLevel (see GHL_INTEGRATION.md).
- **Small Group and Group Tours header (2026-12-02):** both landing pages now show the normal menu header (they used the logo-only "minimal" header). Removing `header: minimal` from the page content turns it back on.
- **Tours for Women and Tours for Seniors rebuilt on the landing layout (2026-12-02):** same look as the Small Group page (menu header, split hero with the quiz card, "Why choose" cards, image and text bands, dark package cards, CTA bands, FAQ, reviews). Every text, image, package and link was carried over block by block (`database/migrations/2026_12_04_000300_*`, content in `database/seeders/content/`). Differences:
  - The customer quote (Brenda Duggan / Sandra Fowlow) sits under the hero text on desktop and is hidden on phones, like the old style pages hid it.
  - Package cards keep each page's own card title ("Historical Ireland (11-Day Tour)"), inclusions list and short description (`lp_packages.cards`). These are the reference's values, not the package table's, so confirm them if the packages change.
  - Decorative pictures were not carried over: the small icons beside the blog cards, the countdown box background (Women), and the flag icon in the sale banner. The "Special Offer" tag picture is kept above the offer bands.
  - The countdown timers had no deadline (no timer showed), so the "Special offers" boxes are plain call-to-action bands with the "GET $1,000 OFF" pill.
  - Two icons that were not in the site's icon set (`hand-holding-heart`, `hand_shake`) use close matches (`social-care`, `support1`). The missing "microphone" icon on the Small Group / Group Tours "Your Dedicated Local Expert" card now shows a guide icon.
- **One H1 per page (2026-12-02):** every page already had exactly one H1. Pages that reuse the generic "Discover the Best Value Vacation to Ireland" headline (Contact, FAQs, Group Payment, Testimonials, Blogs and the three coach sub-pages) keep it as styled text but its tag is a paragraph; a visually hidden H1 carries the page name so each page has its own.
- **Women, Seniors and Group Tours follow the Small Group sequence (2026-12-02):** hero (with the page's own bullets), stats strip, "Why choose" cards, two intro bands, packages, offer band, destination tiles, ... FAQ, reviews, gallery, payments. The page's own text, images, packages and links are kept; migration `2026_12_04_000400_*` replaces the stored content of the three pages.
  - **Stats strip** on Women and Seniors reuses the Group Tours figures (15000+ travelers, 100% customizable, 4.9/5.0, 98% would recommend); these are site-wide numbers, not new claims. Confirm the first label ("Travelers") is right.
  - **Hero bullets** on Women and Seniors are the first four feature titles from the page itself.
  - **Group Tours:** the "Cliffs of Moher" text block became the destination tiles (same layout as Small Group), each tile carrying the paragraph that described it, plus a Belfast tile for the seventh paragraph. The duplicated paragraphs from the reference were dropped.
  - Extra sections with no Small Group slot (second package grid, travel-styles cards, blog teasers, important information, offers, magazine download) stay on the Women and Seniors pages beside the closest matching section.

## Inner-page hero copy (added 2026-12-04, please approve)
New badge, one-line description and three points on About Us, Blogs, Contact Us, FAQs, Group Payment, Testimonials, Meet The Team, Solo Tours, the Group Trip page and the three coach sub-pages. Exact wording is in `database/migrations/2026_12_05_000300_inner_hero_badges_and_descriptions.php`; editable in Admin > Pages. Check in particular: "Irish-owned since 2010", "Support 7 days a week", "Offers for group organizers", and the badge "Ireland’s Top-Rated Tour Experts".


## About Us rebuilt with homepage sections (client request 2026-12-04)
- Deviation from live: story, why book, why choose, stats, steps and reviews now use the homepage layouts. The old story, "Why Choose Dream Trip Ireland?", testimonials, icon band and second review strip blocks are hidden, not deleted (the old story text is reused).
- Confirm: the story says the company began "in the early 2000s" but other copy says "Irish-Owned Since 2010".
- Confirm: the stats (copied from the homepage) are current.
- Hidden copy not shown elsewhere on the page: "Sustainable Tourism", and "Safety First" which mentions COVID-19 precautions.
- Later the same day: the safety/guides/offers strip, review summary and old guide cards were removed in favour of the homepage trust bar and travel guide carousel. The trust bar says "24/7 Support" while the hero says "Support 7 days a week": confirm which.
- Same day: Testimonials, Meet The Team, FAQs, Contact, Blogs, Group Payment, Terms and Privacy now follow the About layout (split hero + homepage trust bar; travel guide carousel except Blogs and Group Payment). Icon strips and review summaries are hidden. Team "See More" opens a details popup (live site: enquiry popup).

## Seven pages follow the Self Drive layout (client request 2026-12-04)
- Small Group Tours, the three coach sub-pages, Group Trip, Tours for Women and Tours for Seniors. Sections outside that layout are hidden (not deleted): extra intros and calls-to-action, destination/gallery tiles, travel-style cards, blog cards, "Important Information", magazine download, and on the Group Trip page the offer bands, promo and perks.
- The hidden promos referred to a "Summer 2025 Flash Sale" and an old summer 2026 sale.
- Confirm still valid: "Book by December 22nd"/"Only 25 spots left" (hidden bands; the same line remains in the Group Trip intro), "50% off for organizers", "$1,000" offers.
- No stat figures exist for the coach sub-pages or Group Trip, so they show the homepage trust bar instead.
- New wording: planning-section text, and coach sub-page hero headlines.
- Headline accent: last one or two words of section headlines are orange sitewide.
- Later: split heroes show only title, description and tick list (badge, review badge, countdown and testimonial quote removed from view).
- Tours for Women now matches Large Group Coach Tours with new copy (please approve), including "Each woman can pay her own share". Old sections, discounts and FAQ are hidden.
- Inner hero titles rewritten to one two-line pattern (see migration 2026_12_05_001000; legal pages in pages/text.blade.php). Please approve.
- Desktop dropdown menus redesigned (client request 2026-12-04): one panel style with photo cards; deviates from the live site.
- Seniors and Group Trip: offer band restyled as a voucher; confirm "Save up to $1,000" (seniors) and "50% off for organizers, 6 or more" and any terms or expiry, none are stated. Why-choose is now the homepage section.
- Package page redesigned (client request 2026-12-04; deviates from live): hero, section links, sticky price card, homepage reviews and travel guide; the old review summary and icon band are removed. One headline size scale applies sitewide.

## Package details copied from WordPress (export of 2026-12-04)
- Itinerary days, long package inclusions (package page only; cards keep the short category list), badges, and missing highlights/overnights/maps/short descriptions were imported. Existing values were not overwritten. "The Emerald & Highland Experience" was added.
- Not imported, please confirm: Full Loop Ireland ("134", "Price go up in 3 days", reviews "183") and Southern Loop Ireland ("127", "Price go up in 5 days", reviews "171"). The countdown wording is static, so confirm it is true before showing it.
- One WordPress route map pointed at a competitor's site (cietours.com) and was not used.
- Itinerary and inclusion text is copied as written in WordPress; proofread before launch.
- Single package pages show the homepage quiz in the hero (client request, 2026-12-04); "Plan This Trip" is new copy.

- About Us story shortened and rewritten (founder story now in third person, year removed); new photo. Testimonials page rebuilt from homepage sections with new call-to-action copy. Please approve the wording.
- Single package sections use a 1390px content width with 90/60px (desktop) and 45/15px (mobile) padding (client request, 2026-12-04).
- Hero quiz headings sit above the quiz card with a pulse/shine animation, and every hero quiz has an orange border (client request, 2026-12-04).
- Inner-page heroes are a single centred column using the homepage quiz (client request, 2026-12-04). Tick-list and card footnote are no longer shown; intro text is hidden on phones and short screens.
- Typography changed to Inter only with a single type scale (resources/css/site/type.css), replacing Fraunces headings (client request, 2026-12-04).
- Homepage (fonts later changed to Playfair Display + Manrope, accent underlined): Fraunces titles in mixed case, neutral eyebrows (new wording: Travel your way, Handpicked itineraries, Traveler stories, Good to know, Plan your trip) and a rounded quiz frame (client request, 2026-12-04). Please approve the labels.
- The homepage look (Playfair Display + Manrope) now applies to every page; package cards use quiet star/badge/discount styling so Get A Quote stands out; payments heading is two lines (client request, 2026-12-04).
- Phones: landing stat strip is a carousel, image+text sections show the heading above the picture, call-to-action band tidied (client request, 2026-12-04). To confirm: the Self-Drive call-to-action text says "expertly planned Escorted Tours".
- Client document "Testimonial Update" applied (2026-12-04): Kortnie Kent replaces Lisa Rochell-Kirk (unpublished); star rating set to 5 (not stated in the document, please confirm).

## Wording changes from client documents (2026-12-04)
- "149 Private Tours" is now "149 Tours" (homepage and About Us).
- Self-drive stat "Popular Routes" is now "Routes Available".
- The three "5-star" stats (self-drive, chauffeur, coach) are now "Bespoke / Handpicked Stays".
- FAQ: "213+ five-star reviews" is now "213+ Google Reviews". The Google review count setting still says 105: confirm which figure is right.
- "DreamTripsIreland" is written "Dream Trips Ireland" in page text, titles and FAQs. Domain names and customer reviews are unchanged.

- Package card discounts (and the discount shield on style pages) are red (#c8102e), not the orange accent (client request 2026-12-04).

- Homepage gallery: five photos replaced with client-supplied files (images/wp/2026/12/gallery-*). No new Ashford Castle photo was supplied, so it is unchanged. DIY column: "Expert Planning" is now "Hours of Planning" (2026-12-04).

- Admin > Packages form is now seven tabs (Basics, Price, Package box, Images, Package page, Itinerary, Search and sharing) with a Save bar that stays in view. Any admin form with three or more headings uses tabs. Field names and saving are unchanged (2026-12-08).

- Admin > Packages now follows the WordPress edit screen: title and URL on top, one card per section (images, price, package box, package page, itinerary, search), and a right-hand sidebar with Publish, categories and package details. HTML fields (description, day details) use a visual editor with an HTML-code switch; itinerary days are collapsible cards with picture previews (2026-12-08).

- Admin > Pages has a "Page layout" choice per page (Default, Full Width, Canvas), modelled on the WordPress templates. Canvas hides the header, footer and sticky call-to-action bar. All pages start as Default (2026-12-08).
