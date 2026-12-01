# Image, icon and font credits

## Photos and graphics
By the owner's decision during planning, **all photos and graphics were reused from the existing dreamtripsireland.com site**. They were downloaded once, converted to WebP and stored in `public/images/wp/<year>/<month>/` (with 480/960/1600px variants), so nothing is hot-linked.
**The site owner confirms they hold the rights to these images.** The following groups need attention:

| Group | Files | Note |
|---|---|---|
| Unsplash | `2023/11/troy-spoelma-LPBikXXgRZo-unsplash-*` (7 files, Blogs page) | Unsplash License: free to use, attribution appreciated (photographer Troy Spoelma) |
| Tourism Ireland / Fáilte Ireland Content Pool (likely) | files named `*-social-media-*` and `*-master-*` (13 files, e.g. `inisheer-island-co-social-media-…`, `selfdrive-the-vee-…-master-…`) | Content Pool images are licensed for promoting Ireland and usually require a credit line (e.g. "© Tourism Ireland"). **Confirm** the terms and add credits where required |
| Route maps | `images/wp/maps/goeurotours_*` (13 maps) | Originally served from a `goeurotours` cloud bucket. **Confirm** Dream Trips Ireland may use them (shared ownership with Go Euro Tours?) |
| Customer avatars | review avatars | Taken from the reference's Google review widget; used only with verified testimonials. **Confirm**, or replace with initials (the template falls back to an initial automatically) |
| Logos ("We are featured in") | homepage logo marquee | Appear to be sister/partner brands rather than press. **Confirm** they may be shown |
| Brand logo / favicon | `2025/01/DTItransparent.webp`, `favicon-32.png` | Dream Trips Ireland's own |

New uploads go through the Media library (WebP conversion, required alt text). Only upload images you have rights to.

## Icons
| Source | Licence |
|---|---|
| Font Awesome Free 5 (inline SVGs in `resources/views/components/icon.blade.php`: star, chevrons, envelope, edit, credit-card, phone, calendar-alt, lightbulb, social icons, …) | CC BY 4.0 (icons), attribution in source comment |
| Elementor eicons (a few inline SVGs) | GPL-3.0 |
| ElementsKit "ekiticons" font, subset to the 15 KB of glyphs used (`resources/fonts/ekiticons-subset.woff2`) | GPL-3.0 (ElementsKit Lite) |
| Google "G" logo (review widgets) | Google trademark; used to attribute Google reviews per Google's brand guidelines |

## Fonts (self-hosted through Fontsource npm packages)
Lora, Manrope, Source Sans 3, Inter, Inter Tight, Montserrat, IBM Plex Sans, Roboto, Jost and Poppins, all under the **SIL Open Font License 1.1**.
