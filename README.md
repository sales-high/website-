# Suryarekha Energy: WordPress website

A complete WordPress theme built on the Suryarekha brand kit (navy `#0B2545`, amber `#F5A300`, teal `#0E7C66`, sky `#DCEBFA`; Sora + Inter; light and dark).

## What you get
- Theme: `suryarekha-energy/` (also zipped as `suryarekha-energy.zip`)
- Pages created on activation: Home, About, Services, Solar Calculator, Contact, Privacy Policy, plus a Projects archive
- Home page with hero, services, process, calculator, projects, testimonials and call to action
- Solar savings calculator (`[surya_calculator]`), tariff, yield and cost editable in the Customizer
- Enquiry form (`[surya_enquiry_form]`) with nonce, honeypot, rate limit, email to you and a lead inbox under **Enquiries**
- Custom post types: Projects (with Residential/Commercial/Industrial segments), Testimonials
- Light/dark toggle, sticky header, mobile menu, WhatsApp button, skip link, reduced-motion support
- Brand logos in `assets/img/`, design tokens in `assets/css/tokens.css`

## Install
1. WordPress dashboard > Appearance > Themes > Add New > Upload Theme > choose `suryarekha-energy.zip` > Activate.
2. Activation creates the pages, menu, front page and sample content automatically.
   (Re-run any time from Appearance > Suryarekha setup; existing pages are not overwritten.)
3. Appearance > Customize > **Suryarekha settings**: add phone, WhatsApp number, email, address, hours, social links, hero text, and calculator numbers.
4. Appearance > Customize > Site Identity: set site title and tagline. The brand lockup shows by default; upload a logo only to override it.
5. Replace the three "Sample" projects and the sample testimonial with real ones.
6. Settings > Permalinks > Save (once) so `/projects/` works.

## Before you go public
- Trademark search and filing for "Suryarekha" (see brand kit README).
- Replace all sample copy; add real certifications, project counts and photos.
- Calculator output is indicative; subsidy figures follow the PM Surya Ghar residential slab (₹30,000/kW for the first 2 kW, ₹18,000 for the 3rd kW, max ₹78,000). Check current scheme rules and untick "show subsidy" in the Customizer if they change.
- Have the privacy policy reviewed; install an SMTP plugin so enquiry emails are delivered reliably.
- Fonts load from Google Fonts. For stricter privacy, self-host Sora and Inter.

## Build it with an AI website builder instead
Paste this into your AI builder (Hostinger AI, 10Web, ZipWP, etc.) and upload the logos from `suryarekha-energy/assets/img/`:

> Build a WordPress website for **Suryarekha Energy**, a solar EPC company in India. Tagline: "Engineered sunlight."
> **Pages:** Home, About, Services (Residential, Commercial, Industrial/EPC, O&M, Battery storage), Projects (filterable by Residential/Commercial/Industrial), Solar Calculator, Contact, Privacy Policy.
> **Home sections, in order:** hero (headline "Engineered sunlight for your roof", buttons "Free site survey" and "Estimate my savings"); services grid; 5-step process (Survey, Design and quote, Install, Approvals, Monitor and maintain); savings calculator (monthly bill slider → system kWp, yearly saving, payback); recent projects; testimonials; final call to action.
> **Brand:** Navy #0B2545 (headers, footer, hero), Amber #F5A300 (the sun: buttons and accents only; never amber text on white, use #8A5A00), Teal #0E7C66 (savings, positive states), Sky #DCEBFA (tinted bands), surface #FFFFFF / #F4F7FB, text #0B2545, muted text #4A5B73, lines #D5DEEA. Primary button navy with white text; accent button amber with navy text. Dark mode: surface #0B1A2E, alt #12263F, text #EEF3FA, primary button amber.
> **Fonts:** Sora 700/600 for headings (hero 56px, section titles 40px, card titles 20px), Inter 400/500/600 for text (16px/24px). Uppercase 12px labels with 0.06em tracking.
> **Shape:** 8px radius on buttons and cards, 4px on inputs, 16px on large panels; 1px #D5DEEA borders in preference to shadows; generous spacing (64px section padding desktop, 48px mobile).
> **Logo:** use the supplied SVG; keep clear space equal to one sun-band height; never recolour the sun, add glow, stretch or rotate; use the reversed mark on navy.
> **Features:** sticky header with mobile menu, click-to-call and WhatsApp buttons, contact form (name, phone, email, city, interest, monthly bill, message) saving leads and emailing the owner, WCAG AA contrast, fast loading, SEO titles and LocalBusiness schema.
> **Tone:** plain, confident, practical; no hype and no invented statistics.
