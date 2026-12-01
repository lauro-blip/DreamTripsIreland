# Admin guide

The admin panel is at **https://your-domain/admin**. It is hidden from search engines and locks for a minute after 5 wrong passwords.

The left sidebar groups everything into **Overview, Website, Tours, Stories and Settings**. The layout and tools match the GoAustriaTours admin, in Dream Trips colours.

## Signing in and roles
Use the email and password you were given. Each person should have their own account (**Settings > Admin users**).

| Role | Can use |
|---|---|
| **Admin** | Everything, including users, settings, integrations and tracking |
| **Editor** | Website content only: pages, menus, design, media, packages, categories, destinations, quiz, blog, testimonials, FAQs |
| **Sales** | Dashboard and enquiries (status, notes). No deleting or exporting, no website editing |

Passwords need at least 12 characters. The site always keeps at least one active Admin, and you cannot delete your own account.

## Dashboard
Pick 7, 30 or 90 days. It shows:
- enquiries in the period, with the change against the previous period;
- how many are still **New**, how many came from Google Ads, and how many were won;
- a chart of enquiries per day and the pipeline by status;
- where enquiries came from: source, campaign, form and package;
- the latest enquiries.

**Site health** lists anything still to set up, each with a "Fix" link: reCAPTCHA keys, GoHighLevel, Google Sheet, Tag Manager, notification email, legal name.
An amber box appears when new enquiries have waited more than 24 hours or a CRM/Sheet sync has failed.

## Enquiries
Every form on the site saves here first, even if the CRM or email is down.
- **Search** by name, email, phone or package. **Filter** by status, form, CRM status or date.
- Open an enquiry to see:
  - **Contact & trip details**, and **Quiz answers** when the enquiry came from the homepage quiz.
  - **Consent record**: the exact wording the person agreed to, the time, their IP address, browser and the page they were on. Keep this; it is your proof of SMS/marketing consent.
  - **Attribution**: first and latest visit source (UTM tags, Google Ads click IDs, referrer, landing page).
- **Status:** New → Contacted → Quoted → Won / Lost. The first change from New records when it was actioned.
- **Notes:** internal only, never sent to the customer.
- **GoHighLevel:** shows Synced, Failed or Skipped. Use **Retry sync** after a failure.
- **Export CSV** downloads the current filtered list (opens safely in Excel).
- **Delete** permanently removes the enquiry and its consent record. Only do this for spam or a data-deletion request.

## Packages
- The list is in the order the site shows them. **Drag** rows (or use ↑ ↓) and press **Save order**.
- Click **Yes/No** in *Published* or *Featured* to switch it instantly. *Featured* packages appear in the homepage carousels.
- **Duplicate** makes an unpublished copy, a quick way to create a similar tour.
- Editing a package:
  - **Prices**: "Price (from)" is the current price. Tick *Show the struck-through original price* only if the original price is higher.
  - **Lists** such as highlights and inclusions take one item per line. Leave *Card inclusions* empty to use the category's standard list.
  - **Images**: paste a path from the Media library, or upload directly. Alt text is required with an upload.
  - **SEO title / meta description**: what Google shows. Aim for about 55 and 150 characters.

## Tour categories & Destinations
Category names, landing-page links and the standard "Package inclusions" shown on cards.

## Pages (page builder)
Every page is a list of **sections**. Click a section to open its fields: text, photos and lists of cards.
- **Live preview:** tick it in the toolbar to see unsaved changes on the real page at Desktop, Tablet or Mobile size. Clicking a section in the preview jumps to its fields.
- **Add a section:** use the add panel, or "+ Below" on a section. A new section starts as a copy of a real example from the site; then change its text and photos.
- **Section tools:** each section has **Duplicate**, move, **Hide** (kept but not shown) and **Delete**. The home page keeps its sections in a fixed order.
- **Photos:** "Choose photo" opens a picker with three tabs:
  - the Media library;
  - every photo from the original site;
  - **Upload new** (alt text required).
- **Undo / Redo:** Ctrl+Z and Ctrl+Shift+Z while editing. Nothing goes live until you press **Save**.
- **History:** every save keeps the previous version (the last 30). "Restore" puts an earlier version back and keeps the current one, so a restore can be undone.
- **Highlights and line breaks:** `[[words]]` highlights words in a heading, and `|` starts a new line.
- **New page:**
  1. Choose a layout: Info, Travel-style or Landing.
  2. Give it a title; the web address is made from it.
  3. Add sections, tick Published and save.
- **Duplicate** copies any page as an unpublished draft. Built-in pages can't be deleted; pages you made can.
- **Side panel:** title, address, Published, SEO title, meta description, social sharing photo, and hide from search engines.
- **Legal pages** (Terms, Privacy) are edited as HTML text.

## Menus
- **Header menu:** rename, reorder, hide or add links, and choose which item opens a dropdown.
- **Dropdown panels:** the Coach Tours feature card, and the photo cards under Coach Tours, Travel Styles and About Us.
- **Mobile menu:** which items show there, plus its buttons and texts.
- **Footer quick links**, the top-bar **Enquire** button and the sticky-bar texts.

"Reset to the original site" restores all of these.

## Design
- **Palette:** choose a ready-made palette, or set each colour (accent, dark sections, header, navy, sections).
- **Text and buttons:** display and body fonts, CAPITALS or normal headings, and the button shape.
- **Readability** warns when text would be hard to read.
- **Preview on the site** shows the design only to you until you save. **Reset** returns to the Dream Trips brand.

## Quiz (homepage quiz)
The steps of the hero quiz, in order. For each step you can:
- reorder or hide it;
- edit the question;
- choose where the answer is saved: a standard field (such as tour type) or a new custom answer;
- choose the style: picture tiles, dropdown or date.

**Answers** edits a step's options (label, stored value, picture). The contact step is always last. "Reset to the original quiz" restores the original questions.

## FAQs, Testimonials, Blog posts
- **FAQs:** choose where each appears (homepage or FAQs page), then publish and order.
- **Testimonials:** only reviews ticked **Verified genuine review** appear on the site. Only tick it for real reviews you can show came from a real customer (for example on your Google profile). "Show on" picks the pages.
- **Blog posts:** title, URL, categories, excerpt, body, featured image and alt text, publish date, SEO fields.

## Media library
Upload JPG, PNG, WebP or GIF up to 10 MB. Images are converted to WebP, resized to a maximum of 2400px, and small/medium/large versions are made automatically so phones download less.
**Alt text is required:** describe what the picture shows, e.g. "Cliffs of Moher at sunset".
Copy an image's path (click the path box) into any image field. Deleting an image breaks any page still using it.

## Trust & tracking
- **Contact details:** phone, email, address and social links. Leave a social link blank to hide it.
- **Reviews:** the review summary line, Google rating and count. Keep them truthful and in sync with Google.
- **reCAPTCHA keys:** leave the secret blank to keep the current one.
- **Tracking IDs:**
  - Google Tag Manager (`GTM-XXXXXXX`);
  - Microsoft Clarity (heatmaps and recordings);
  - Google Ads conversion ID and label (only if you don't use Tag Manager);
  - Meta Pixel.

Clarity and the Meta Pixel load only after the visitor accepts cookies.

## GoHighLevel and Google Sheet
- **GoHighLevel** shows whether the CRM sync is on, tests the connection and creates any missing custom fields. For security, the token and location ID stay in the server's `.env` file.
- **Google Sheet** adds every enquiry as a row, with one tab per form. It takes about 3 minutes to set up:
  1. Follow `docs/reference/GOOGLE_SHEET.md`.
  2. Paste the web app URL and secret into the admin.
  3. Press "Send a test row".

  Failed rows can be re-sent from the enquiry page.

## Site settings
- **Brand / legal company name:** the legal name appears in the consent text on every form, so changing it changes the consent wording.
- **Footer:** the footer logo, footer text and copyright line.
- **Enquiries:** who receives the new-enquiry email (comma-separated).
- **SEO defaults:** used where a page has no SEO title or description of its own.
- **Magazine PDF:** if set, the "Download our free travel magazines" buttons link to it; otherwise they open the enquiry form.

## Good practice
- Keep prices, review counts and statistics truthful; see CONTENT_TO_CONFIRM.md.
- Don't upload photos you don't have the rights to.
- Log out on shared computers.
