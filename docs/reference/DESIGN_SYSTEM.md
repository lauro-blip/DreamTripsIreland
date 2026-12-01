# Design system

All values were measured on the live site (1440 / 768 / 390) and live in `resources/css/app.css` (`@theme` tokens) and `resources/css/site/*.css`. Measured values are noted in CSS comments next to the rules.

## Colours (`--color-*`)
| Token | Hex | Use |
|---|---|---|
| `orange` | `#FF9E0D` | Primary CTAs, eyebrows, stars, highlighted headline words |
| `orange-alt` / `orange-line` | `#FFB000` / `#EEB72B` | Outline buttons, review pill |
| `orange-deep` | `#E65C00` | Form frames, Group Payment steps, blog "Read More" pills |
| `green-950` / `green-900` | `#13331E` / `#11311C` | Header/nav, package cards, footer |
| `green-800` / `green-700` | `#154426` / `#046141` | Mega-menu headings, icon circles |
| Group Payment green | `#1E9F5E` | Older-template headings (Group Payment, Blogs) |
| `navy-950` | `#001C25` | Top bar on inner pages, dark bands, footer bottom bar |
| `ink` | `#181818` | Headings on light backgrounds |
| `beige` / `cream` / `mint` | `#ECE8DF` / `#F8F7F3` / `#EAF8F1` | Section backgrounds |
| `grey-text` | `#7A7A7A` | Intro paragraphs |

## Typography (self-hosted via Fontsource, OFL)
| Family | Where |
|---|---|
| **Lora** 400–700 | Homepage display headings, package card titles, prices |
| **Manrope** 300–700 | Homepage body/UI, eyebrows, buttons |
| **Source Sans 3** 400 | Homepage intro paragraphs |
| **Inter** 400–800 / **Inter Tight** 300–400 | Navigation, landing, style and info pages |
| **Montserrat** 400–700 | Package detail page, style-page card titles, Group Payment, Blogs |
| **IBM Plex Sans** 400 | Style-page card tag lines and package descriptions |
| **Roboto** 400–600 | Review widgets, guide cards |
| **Jost** 400, **Poppins** 900 | Isolated reference elements |
| ElementsKit icon font (15 KB subset) + inline SVG (`<x-icon>`) | Icons |

## Layout
- Containers: 1390px wide (homepage), 1140px boxed; style pages use 1220–1270px grids measured per section.
- Breakpoints: desktop above 1024px, tablet 768–1024px, phone at 767px and below.
- Page horizontal overflow is clipped (`overflow-x: clip`). No section may overflow at 360px.

## Components (Blade)
| Component | Notes |
|---|---|
| `<x-img>` | WebP + `srcset` (480/960/1600) + width/height + lazy loading; `fetchpriority` for heroes |
| `<x-icon name>` / `<x-ico>` | Inline SVG set (Font Awesome Free / eicons) and icon-font aliases |
| `<x-enquiry-form form>` | The only form component (fields, consent, reCAPTCHA, honeypot) |
| `<x-package-card>`, `<x-package-row>` | Homepage carousels (inclusions fall back to category defaults) |
| `<x-review-card>`, `<x-faq-list>`, `<x-post-card>`, `<x-countdown>`, `<x-group-payments>` | Shared sections |
| Carousel (`x-data="carousel({autoplay})"`) | Native CSS scroll-snap; arrows, dots/dashes, loop pagination, autoplay only while on screen |

## Page templates and blocks
| Template | Pages | Blocks |
|---|---|---|
| `home` | `/` | `resources/views/home/*` (16 sections in reference order) |
| `landing` | Self Drive, Private Escorted, Coach Tours (+ small/large/new), Group / Small group | `blocks/lp-*` and the style blocks |
| `style` | Solo, Women, Seniors, Ultimate Group Trip | `blocks/style/*`; `hide_mobile` flag per block |
| `info` | About, Travel Agents, Testimonials, Contact, FAQs, Group Payment, Blogs, Thank You | `blocks/info/*` (incl. `group_payment`, `blog_index`, `quote_reviews`, `contact_today`) |
| `text` | Terms, Privacy | Sanitised HTML body |
| Package | `/package/<slug>/` | `packages/show.blade.php` |

## Motion
Fade-up on scroll (`.reveal`, IntersectionObserver), counters, sticky header drop-in, and the logo marquee. All of it is disabled under `prefers-reduced-motion`.

## Admin panel
The admin has its own Tailwind bundle, `resources/css/admin.css` (entry in `resources/js/admin.js`), which uses `@import 'tailwindcss' source(none)` and scans only the admin views and JS.
- It uses the GoAustriaTours admin token names (`brand`, `cta`, `sand`, `line`, `muted`) with Dream Trips values: brand `#11311c`, cta `#ff9e0d`, sand `#ece8df`.
- Headings use Cormorant Garamond.
- Shared components: `x-admin.button`, `x-admin.field` and `x-admin.icon`.

The public **Design** screen (`App\Support\Design`) overrides the site's `@theme` colour and font tokens. It does this with an unlayered `:root` block printed in `layouts/site.blade.php`, so the stylesheet is never rebuilt. A few hard-coded hex colours in the site CSS are not affected.
