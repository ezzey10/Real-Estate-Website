---
version: alpha
name: Real Estate
description: A bright, spacious real-estate interface system with dark editorial bands and a single royal blue signal.
colors:
  ground: "#f3f4f6"
  paper: "#ffffff"
  ink: "#000000"
  ink-soft: "#333333"
  muted: "#9e9e9e"
  line: "#c9c9c9"
  accent: "#1446A0"
  night: "#040404"
typography:
  sans:
    fontFamily: system-ui, -apple-system, "Segoe UI", sans-serif
  mono:
    fontFamily: ui-monospace, "Cascadia Mono", "Segoe UI Mono", monospace
  display-large:
    fontSize: 80px
    lineHeight: 80px
    fontWeight: 400
    letterSpacing: -0.07em
  display-section:
    fontSize: 56px
    lineHeight: 64px
    fontWeight: 400
    letterSpacing: -0.05em
  heading:
    fontSize: 40px
    lineHeight: 44px
    fontWeight: 400
    letterSpacing: -0.05em
  supporting:
    fontSize: 22px
    lineHeight: 26px
    fontWeight: 400
    letterSpacing: -0.04em
  service:
    fontSize: 20.8px
    lineHeight: 25px
    fontWeight: 400
    letterSpacing: -0.04em
  body:
    fontSize: 16px
    lineHeight: 21px
    fontWeight: 400
    letterSpacing: -0.04em
  label:
    fontSize: 12px
    lineHeight: 12px
    fontWeight: 400
    letterSpacing: 0em
rounded:
  base: 12px
spacing:
  gutter: 32px
components:
  button-primary:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.paper}"
    rounded: 2px
    padding: 10px
  button-primary-hover:
    backgroundColor: "#10367B"
    textColor: "{colors.paper}"
  button-primary-active:
    rounded: 10px
  button-secondary:
    backgroundColor: "#e7e9ec"
    textColor: "{colors.ink}"
    rounded: 2px
    padding: 10px
  button-secondary-hover:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.paper}"
  service-tile:
    backgroundColor: "{colors.ground}"
    textColor: "{colors.ink-soft}"
    padding: 26px
  editorial-card:
    backgroundColor: "{colors.ground}"
    textColor: "{colors.ink}"
    rounded: "{rounded.base}"
  process:
    backgroundColor: "{colors.night}"
    textColor: "{colors.paper}"
  contact-panel:
    backgroundColor: "{colors.night}"
    textColor: "{colors.paper}"
  property-listing:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.base}"
    padding: 20px
---

## Overview

A real-estate website that uses a bright editorial ground, left-anchored typography, dark photographic or illustrated bands, and one royal blue signal to make listings feel clear and connected.

## Colors

Use `{colors.ground}` as the primary page surface and `{colors.ink}` for primary text. Use royal blue for primary actions, active filters, listing labels and links. Use white text on blue. In light mode, Warri appears in royal blue without an underline or highlight. Use `{colors.night}` for process and contact bands, `{colors.paper}` for elevated content and copy on dark surfaces, and `{colors.line}` for hairline separation.

In dark mode, use black for the page, `#0C0E12` for panels and `#171B22` for inset controls. Fade the hero photo into the panel behind the text on both desktop and mobile. Set Warri in `#86AFFF` for contrast and keep action buttons royal blue.

## Typography

Use the sans-serif role for displays, headings, supporting copy, service names, and body text. Use the mono role for labels, metadata, dates, navigation, and small uppercase information. Keep display and section typography at regular weight with tight negative tracking.

## Layout

Text anchors left. Separate service tiles with 1px hairlines and the `{spacing.gutter}` gutter. Keep dark process and contact content in a compact row, collapse to a stacked arrangement on narrow widths, and keep real-estate listing details in clearly separated bands.

## Shapes

Use `{rounded.base}` for large cards and image surfaces. Keep primary actions at a 2px corner radius, and use the 10px press state only for that restrained interaction.

## Components

Buttons use a royal blue primary fill or pale secondary fill, and remain unchanged in size and position across hover and press states. Listing cards separate image, property identity, details, and price/action into distinct bands. Dark process and contact panels use pale mono accents against strong dark surfaces.

## Do's and Don'ts

- Do use one royal blue signal for the strongest status or action.
- Do use regular-weight, tightly tracked display type.
- Do use mono uppercase labels for metadata and navigation.
- Do keep corners square for compact actions.
- Don't use saturated colors beyond royal blue.
- Don't use heavy bold, ornamental gradients, or stock-photo placeholders.
