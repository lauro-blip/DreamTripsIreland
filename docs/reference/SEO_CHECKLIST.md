# SEO checklist

## Implemented
| Item | How |
|---|---|
| URLs | Original WordPress permalinks kept (`/about-us/`, `/package/<slug>/`, `/<post-slug>/`). Slashless URLs 301 to the slashed form. Legacy URLs redirect in one hop (`/home/`, `/contact/`, `/get-quote/`, `/women-tours/`, `/senior-tours/`, `/tours-for-senior/`, and `/tours/` → `/tours-for-seniors/` as on the reference) |
| Titles & descriptions | Per page, package and post (`seo_title`, `meta_description`, editable in the admin); site defaults in Site settings |
| Canonical | `<link rel="canonical">` on every page (self-referencing, trailing slash) |
| Open Graph / Twitter | Title, description, URL, image (`og_image`, or the page/package image, or the default) |
| Structured data | `TravelAgency` (organization, every page); `BreadcrumbList`; `FAQPage` (FAQ sections); `TouristTrip` (packages, with offer price in USD); `Article` (blog posts). No ratings markup, because review figures are unconfirmed |
| Sitemap | `/sitemap.xml`, generated from published, indexable pages, packages and posts with `lastmod` |
| robots.txt | Production: allows all except `/admin/`, `/thank-you/`, `/enquiries`, and points to the sitemap. Any other environment: `Disallow: /` (staging stays out of Google) |
| noindex | Thank You page (meta + robots.txt) and the whole admin (`X-Robots-Tag: noindex, nofollow` + meta). Any page can be set to noindex in the admin |
| Headings | One `<h1>` per page, sections use `<h2>`/`<h3>` |
| Images | WebP, `width`/`height` set (no layout shift), `srcset` 480/960/1600 + `sizes`, lazy loading below the fold, hero preloaded per breakpoint, alt text required on upload |
| Performance | gzip and long cache headers (`public/.htaccess`), fingerprinted assets, self-hosted fonts with `font-display: swap`, modal forms rendered on demand |
| Accessibility | Skip link, labelled fields, error messages linked to inputs, focus trap in modals, keyboard-operable menus and carousels, reduced-motion support |
| Language/locale | `<html lang="en">`; timezone Europe/Dublin |

Lighthouse SEO scored 92–100 on the tested pages in production mode. The remaining deduction is the generic link text "More Info" / "Read More", copied from the reference; see CONTENT_TO_CONFIRM.

## Launch checklist
- [ ] `APP_ENV=production`, `APP_URL` = final https domain (canonicals and sitemap use it)
- [ ] Visit `/robots.txt`; it must **not** say `Disallow: /`
- [ ] Verify the domain in **Google Search Console**, submit `/sitemap.xml`
- [ ] Set up 301 redirects for any other old URLs that get traffic. The live site has about 175 URLs, many of them test or legacy pages; export the top landing pages from Search Console or Analytics and map them (add `Route::get('/old/', fn () => redirect(u('/new'), 301));` in `routes/web.php`)
- [ ] Fill SEO title and description for each page and package in the admin (several are empty on the reference too)
- [ ] Set the default social sharing image in Site settings
- [ ] GTM installed, GA4 receiving page views, `generate_lead` configured as a conversion
- [ ] Google Business Profile links to the new site; review counts on the site match Google (CONTENT_TO_CONFIRM)
- [ ] Rich Results Test on the homepage, one package and the FAQs page
- [ ] PageSpeed Insights on the live domain (mobile and desktop)

## Ongoing
- New blog posts: unique title and description, featured image with alt text, a category, internal links to relevant packages.
- Unpublishing a package removes it from the sitemap. Add a redirect if it had traffic.
