# Elementor templates

These are individual Elementor page templates (not a full Site Settings kit). Install the **Atelier Stays** theme first, then in WordPress open **Templates → Saved Templates → Import Templates** and import the JSON files in this folder. Create a page for each imported template, choose **Elementor Full Width** or the theme's default page layout, insert the saved template, then publish. Set the Home page under **Settings → Reading**.

The Home and Contact templates use the `[atelier_stays_booking_form]` shortcode provided by the theme. The Home template uses `[atelier_stays_booking_form compact="true"]` for its date-and-guest bar, which passes those details to the full enquiry form below. The shortcode sends an availability enquiry to the WordPress administration email; it does not check inventory, take payment, or confirm a booking. Configure working email delivery on the WordPress host before launch. The request-only flow is also included in the theme's default homepage.

All imported content uses normal Elementor containers and widgets, so headings, copy, buttons and image widgets can be edited in the visual editor. The theme registers Elementor Theme Builder header and footer locations; publish your own Header/Footer templates to replace the built-in ones. Theme Builder locations and the shortcode are available with Elementor Free; advanced form-builder features are not required.

## Templates included

- `atelier-stays-home.json` — editorial landing page with availability callout and story sections
- `atelier-stays-about.json` — brand story page
- `atelier-stays-contact.json` — contact details and working enquiry form

The Rooms archive and individual room pages are supplied as WordPress theme templates and use the **Rooms** content type in the dashboard. Add a featured image, excerpt and long description to each room. Replace all demo copy, links, address, email, phone number and imagery before publishing.
