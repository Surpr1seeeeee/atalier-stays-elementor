# Atelier Stays

A polished WordPress starter theme and Elementor page-template set for an independent boutique hotel or aparthotel. It is designed to give a small property a useful starting point: story-led pages, a room catalogue, responsive navigation and a direct availability-enquiry flow without requiring a booking plugin.

## What is included

- Installable classic WordPress theme with responsive layouts, accessible mobile navigation, custom logo and primary/footer menu locations.
- Elementor support, theme header/footer locations, full-width page content, and three importable Elementor page templates.
- A **Rooms** custom post type with archive and individual-room layouts, featured images, excerpt and editor support.
- A request-only stay enquiry form. Date and guest details flow from the compact availability bar into the full contact form; the form validates input and sends an email to the site's administration address.
- Editorial demo homepage, about, room listing, contact and CTA sections, with clear placeholder hotel identity and example room rates.

## Install

1. Run `python3 scripts/package.py` and upload `dist/atelier-stays-theme.zip` at **Appearance → Themes → Add New → Upload Theme**. The build also creates `dist/atelier-stays-elementor-templates.zip` for sharing the Elementor templates separately.
2. Activate **Atelier Stays**. Install Elementor (free) for visual page editing.
3. Add a navigation menu at **Appearance → Menus** and assign the Primary navigation and Footer navigation locations. Set the Site Title in **Settings → General**.
4. For editable pages, import the JSON files in [`elementor/templates/`](elementor/templates/README.md) through **Templates → Saved Templates → Import Templates**. Create pages and insert their saved templates. Set the Home page under **Settings → Reading**.
5. Add room entries under **Rooms**. Set featured images and write an excerpt with practical room details such as size, bed and occupancy.
6. Configure WordPress email delivery and the correct **Administration Email Address**. Test the enquiry flow end-to-end before launch.

If you leave the front page content empty, the theme renders its demo homepage. Once a page has Elementor or editor content, that content is used instead.

## Booking enquiry behavior

This is deliberately an enquiry flow, not a booking engine. It does not check room inventory, calculate live rates, reserve dates, take payment or send guest confirmation. It emails the site's configured administration address. For real-time bookings, connect a booking provider and replace the enquiry button/form with that provider's approved integration. The form relies on the site's mail configuration; use a reputable SMTP or transactional email service if the host cannot deliver mail.

The Elementor templates can insert the theme's form with `[atelier_stays_booking_form]` in a Shortcode widget. The compact date/guest bar on the demo homepage is a progressive enhancement that transfers those values into the full enquiry form.

## Demo assets and customization

The demo photography is referenced remotely from Unsplash and is not included in the theme package. Replace each demo image with media you have permission to publish, and use your own WordPress Media Library images for stable production hosting. Demo property details, rates, address, email, telephone and testimonial are fictional examples: update them before launch. Google Fonts are loaded remotely; self-host fonts or change the theme stylesheet if your deployment requires local assets.

The theme is GPL-2.0-or-later. See [`LICENSE`](LICENSE). WordPress, Elementor and all external media/font services remain subject to their own terms and licenses.

## Marketplace submission status

This repository is a working product prototype, not a verified TemplateMonster submission package. Before listing, prepare a clean installable theme zip and a separate Elementor-template bundle; test the installation and imports on a fresh supported WordPress environment; replace remote demo photography with locally hosted, clearly licensed media; complete theme/plugin compatibility and accessibility checks; provide original preview screenshots, a live demo, support and changelog details; and confirm the marketplace's current technical, licensing and packaging requirements. The prototype makes no claim about sales or price.

## Development checks

- Build marketplace-style installable archives with `python3 scripts/package.py`
- `php -l` on all PHP files
- Parse each Elementor JSON template with a JSON parser
- Test on the minimum supported WordPress/PHP versions and current Elementor
- Verify mail delivery, mobile layouts, keyboard navigation, image loading and theme-builder header/footer behavior on a fresh WordPress install
