# Jubba RE design guide

This guide defines the visual language for the Jubba RE public pages, account screens, chat and admin pages. Use it when creating or updating page sections, property listings, and interactive
controls. Keep the layout calm and easy to scan.

## Design principles

- Let the architecture and property photos provide visual interest; keep the interface
  quiet and uncluttered.
- Use generous whitespace, light typography, and thin dividers to create an editorial rhythm.
- Reserve dark surfaces for the hero text overlay and the contact panel. Use a soft neutral for
  broad content bands.
- Treat blue as a small, useful accent for status labels, arrows, section markers, and step numbers.
- Keep interactions subtle, consistent, and easy to understand.

## Color palette

Use these colors consistently. Shared variables live in [site.css](../public/assets/css/site.css).

| CSS variable | Value | Intended use |
| --- | --- | --- |
| `--bg` | `#fafaf8` | Main page and card surfaces |
| `--tint` | `#ebeceb` | Secondary surfaces and the buying-process band |
| `--fg` | `#090a0b` | Main text, hero overlay, and contact panel |
| `--muted` | `#5d6060` | Supporting text and metadata |
| `--line` | `#dedfdd` | Thin borders and dividers |
| `--accent` | `#4d6070` | Restrained interface accent |

Use ground-colored text on dark surfaces. Do not introduce extra colors without design review.
Keep blue out of large image areas; use it for small interface details instead.

## Typography

- Use **Manrope**, weights 300 and 400. The CSS fallback is `"Avenir Next", sans-serif`.
- Main and section headings: **34px / 40px**, weight 300, letter spacing `-0.010em`.
- Property titles and smaller headings: **22px / 29px**, weight 300, letter spacing `-0.010em`.
- Body copy: **18px / 1.42**, weight 300, letter spacing `-0.010em`.
- Labels and metadata: **12px / 18px**. Use weight 400 selectively for prices and actions.

Favor sentence case and short, clear copy. Avoid bold display type, tight text blocks, and
unnecessary uppercase labels.

## Layout and spacing

- Center primary content in a shell capped at **1320px** wide.
- Use **28px** side gutters on desktop; reduce them on small screens.
- Keep clear separation between sections. Inside cards and controls, use compact, consistent
  spacing in the **14–28px** range.
- Use mostly square corners for cards and photos. Buttons are pill-shaped with a
  **22px** radius; circular arrow badges use a 50% radius.
- Separate content with 1px hairlines rather than heavy borders or shadows.

## Components

### Navigation

Use the compact wordmark, straightforward text links, and one pill-shaped contact action. Keep the
navigation uncluttered; hide the link row on narrow screens while retaining the brand and contact
action.

### Buttons and links

- Standard pill actions have a **44px** minimum height, a thin inset border, and a circular
  **26px** arrow badge.
- On hover, gently tint the surface and move the arrow a few pixels. Use a **300ms**
  `cubic-bezier(.4, 0, .1, 1)` transition.
- Keep a visible keyboard-focus outline. Make sure icon-only decoration does not replace the
  action's accessible text.
- Listing-card actions stay aligned across a row and do not lift on hover.

### Hero

Use a full-width, Nigerian architectural photo as the background. Place the main copy over
a translucent dark panel on the left so it remains readable while the photo shows through.
Use light text over that panel and keep the call to action clear.

### Property listings

On wide screens, show three cards in a row; stack them on small screens. Each card contains:

1. A Nigerian property photo and a compact blue status badge.
2. The property name, location, and price.
3. A divider and concise facts such as bedrooms, bathrooms, and floor area.
4. A “Request details” pill action.

Keep the image heights, card borders, metadata spacing, and action positions consistent. Use a
subtle border-color change and restrained image zoom for hover feedback; do not add heavy shadows.

### Buying process

Use the cool neutral background with dark text, thin dividers, and blue step labels. Keep the steps
in three columns on wide screens and stack them on narrow screens.

### Contact panel and footer

The contact panel is the primary dark content surface. Use light text and a light pill action with
clear contrast. Separate the footer with a hairline and keep its supporting links and text
understated.

## Motion and accessibility

- Use **300ms** for button, arrow, and photo transitions. Small link-color changes may use
  **200ms** with `cubic-bezier(.4, 0, .2, 1)`.
- Keep movement slight and purposeful. Avoid animation that distracts from property information.
- Respect `prefers-reduced-motion` by removing movement and smooth scrolling.
- Preserve semantic headings, descriptive alt text, keyboard access, visible focus
  styles, and readable contrast.

## Responsive behavior

- At **900px** and below, tighten the listing layout and expand the hero's text overlay.
- At **620px** and below, stack listing cards and process steps, and keep the hero copy layered over
  its background photo.
- Check that text, prices, and card actions remain readable and aligned, with no horizontal
  overflow.

## Dark mode

The theme button adds the `dark` class to the page root. Use the variables from [site.css](../public/assets/css/site.css) so your page changes with it. The page uses #090a0b, cards use #101213 and inset areas use #191c1e. Primary text uses #fafaf8. Small links use #b6ccde for contrast. The slate badges keep their light text.

## Where to make changes

[site.css](../public/assets/css/site.css) controls shared colours, text, forms, navigation, sidebars and buttons. [warri.css](../public/assets/css/warri.css) handles the landing page, property cards, search, chat and sign-in screens.

Use the [shared components](../views/components/README.md) when building a page. The [card](../views/components/cards.php) shows move-in costs and available facts. Never invent measurements. The [scene](../views/components/scene.php) selects the photo. The two-column dashboard leaves room for its sidebar.

Check the page with the theme switch in both positions. At phone widths open the menu, try the controls and check that long names and prices wrap.
