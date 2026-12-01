# Admin guide

The admin panel is at **https://your-domain/admin**. It is hidden from search engines and locks for a minute after 5 wrong passwords.

## Signing in
Use the email and password you were given. Ask the developer for an account; each person should have their own.

## Dashboard
Shows enquiries this week, how many are still **New**, how many have not been actioned after 24 hours, and failed CRM syncs, followed by the 10 latest enquiries.
Red banners mean something needs setting up, for example "GoHighLevel is not connected" or "reCAPTCHA is using test keys".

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

## Pages
Edit the text and images of every page section by section, in the order they appear.
- `[[words]]` marks the highlighted (coloured) words in a heading, and `|` starts a new line.
- Settings on the right: title, published, SEO title, meta description, social image, hide from search engines.
- *Advanced: edit page structure (JSON)* adds, removes or reorders whole sections. Only use it if you are comfortable with JSON; mistakes are rejected, not saved.

## FAQs, Testimonials, Blog posts
- **FAQs:** choose where each appears (homepage or FAQs page), then publish and order.
- **Testimonials:** only reviews ticked **Verified genuine review** appear on the site. Only tick it for real reviews you can show came from a real customer (for example on your Google profile). "Show on" picks the pages.
- **Blog posts:** title, URL, categories, excerpt, body, featured image and alt text, publish date, SEO fields.

## Media library
Upload JPG, PNG, WebP or GIF up to 10 MB. Images are converted to WebP, resized to a maximum of 2400px, and small/medium/large versions are made automatically so phones download less.
**Alt text is required:** describe what the picture shows, e.g. "Cliffs of Moher at sunset".
Copy an image's path (click the path box) into any image field. Deleting an image breaks any page still using it.

## Site settings
- **Brand / legal company name.** The legal name appears in the consent text on every form; changing it changes the consent wording.
- **Contact:** phone, email, address and social links (leave a social link blank to hide it).
- **Enquiries:** who receives the new-enquiry email (comma-separated).
- **Reviews:** the review summary line, Google rating and count. Keep them truthful and in sync with Google.
- **Tracking:** the Google Tag Manager ID (format `GTM-XXXXXXX`) and the reCAPTCHA keys. Leave the secret blank to keep the current one.
- **SEO defaults:** used where a page has no own SEO title or description.
- **Magazine PDF:** if set, the "Download our free travel magazines" buttons link to it; otherwise they open the enquiry form.
- **GoHighLevel → Test connection** checks the CRM credentials stored on the server.

## Good practice
- Keep prices, review counts and statistics truthful; see CONTENT_TO_CONFIRM.md.
- Don't upload photos you don't have the rights to.
- Log out on shared computers.
