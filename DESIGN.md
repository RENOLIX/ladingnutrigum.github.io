---
name: NutriGum
description: The gummy sachet, front and back. Raspberry fields sell, white back panels inform.
colors:
  raspberry: "#C8103E"
  raspberry-hi: "#DC1A4B"
  raspberry-deep: "#7A0A27"
  raspberry-ink: "#5C071D"
  butter: "#FFD84D"
  label-pink: "#F9C9D3"
  ink: "#24080F"
  ink-soft: "#5E4148"
  paper: "#FFFFFF"
  mist: "#FBF1F3"
  rule: "#EBD9DE"
  field-stroke: "#E2CBD1"
  on-raspberry: "#FFE3E9"
  on-raspberry-soft: "#FFDCE4"
  on-deep: "#F4C2CE"
  ok-green: "#0F7A43"
  error: "#B00D36"
typography:
  display:
    fontFamily: "Archivo, Cairo, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(2.5rem, 10.6vw, 4.6rem)"
    fontWeight: 900
    lineHeight: 0.92
    letterSpacing: "-0.045em"
  headline:
    fontFamily: "Archivo, Cairo, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(2rem, 7vw, 3.4rem)"
    fontWeight: 800
    lineHeight: 1.02
    letterSpacing: "-0.03em"
  title:
    fontFamily: "Archivo, Cairo, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "1.2rem"
    fontWeight: 800
    lineHeight: 1.2
    letterSpacing: "-0.015em"
  body:
    fontFamily: "Archivo, Cairo, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.55
  lede:
    fontFamily: "Archivo, Cairo, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "1.1rem"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: "Archivo, Cairo, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "0.8rem"
    fontWeight: 700
    letterSpacing: "0.06em"
  numeral:
    fontFamily: "Archivo Narrow, Archivo, system-ui, sans-serif"
    fontWeight: 700
    letterSpacing: "-0.01em"
    fontFeature: "tnum, lnum"
rounded:
  field: "14px"
  tile: "18px"
  card: "24px"
  coupon: "28px"
  pill: "999px"
spacing:
  gutter: "20px"
  row: "22px"
  section: "84px"
  section-wide: "112px"
  container: "1160px"
  measure: "780px"
components:
  button-white:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.raspberry}"
    rounded: "{rounded.pill}"
    padding: "0 30px"
    height: "60px"
  button-white-hover:
    backgroundColor: "{colors.butter}"
    textColor: "{colors.raspberry-ink}"
  button-raspberry:
    backgroundColor: "{colors.raspberry}"
    textColor: "{colors.paper}"
    rounded: "{rounded.pill}"
    padding: "0 30px"
    height: "60px"
  button-raspberry-hover:
    backgroundColor: "{colors.raspberry-hi}"
  price-sticker:
    backgroundColor: "{colors.butter}"
    textColor: "{colors.raspberry-ink}"
    size: "104px"
  input-field:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.field}"
    padding: "0 16px"
    height: "54px"
  coupon:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.coupon}"
    padding: "26px 20px 24px"
  ruled-panel:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.card}"
    padding: "24px 20px 26px"
  receipt:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "20px"
    padding: "8px 20px"
  chip-gift:
    backgroundColor: "{colors.butter}"
    textColor: "{colors.raspberry-ink}"
    rounded: "{rounded.pill}"
    padding: "3px 9px"
  sticky-bar:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    padding: "10px 14px"
---

# Design System: NutriGum

## Overview

**Creative North Star: "The Sachet, Front and Back"**

The page is a confectionery sachet laid flat. Its front is a drenched raspberry field that sells: monumental white headline, the product photo, the price sticker and a white pill button. Its back is a white information panel set in ink with hairline rules, a nutrition-facts table, a receipt and a tear-off order coupon. The two faces meet at heat-seal crimp edges, the one structural ornament the system owns.

Density is mobile-first and single-column, with long ruled lists instead of card grids. Colour lives in fields, edges and the one butter-yellow accent; text and form controls stay achromatic. Every quantity (price, dose, percentage, count, step number) is set in one engineered digit form: Archivo Narrow 700 with tabular lining numerals. Photography is never boxed; each image is feathered into its field with a soft vertical mask so the product appears to sit in the paper.

**Key Characteristics:**
- Raspberry fields for selling regions (hero, offer, order); deep raspberry for the composition panel; white for everything informational.
- Crimped heat-seal edge wherever a raspberry field meets white.
- One sans family: Archivo 800-900 for headlines, Archivo 400 for text, Archivo Narrow 700 tabular for every number.
- Butter yellow is the only accent, reserved for the price sticker, free-gift marks, VNR bars, white-button hover and focus.
- Frameless, edge-to-edge photos with feathered top and bottom masks.
- Pill buttons, generous radii on containers, hairline rules for structure.

## Colors

A two-field palette: saturated raspberry for the pack front, white with ink for the pack back, and one butter-yellow accent.

### Primary
- **Sachet Raspberry** (raspberry): the selling field. Hero, offer and order section backgrounds, the header, the raspberry button, every functional icon on white, the totals in receipts and the sticky bar price.
- **Pressed Raspberry** (raspberry-hi): hover state of the raspberry button only.
- **Back-Panel Raspberry** (raspberry-deep): the composition (nutrition facts) panel and its crimp edge; the darker field marks "read carefully" content.
- **Raspberry Ink** (raspberry-ink): the footer field and the text colour on butter surfaces (sticker, gift chip, hovered white button).

### Secondary
- **Butter Yellow** (butter): the single accent. Price sticker, gift month tile, "offert" chips, VNR bar fills, check marks in the "sans" chips, filled stars in the hero, `::selection` and the focus ring.

### Tertiary
- **Label Pink** (label-pink): the packaging's own label colour, used in small doses only: trust icons on raspberry, review avatars, the coupon thumbnail backing.

### Neutral
- **Ink** (ink): all text on white; the 2px top rules of lists, FAQ and panels.
- **Soft Ink** (ink-soft): ledes, body copy under titles, secondary lines in rows and coupons.
- **Paper** (paper): page background, button face on raspberry, coupon and receipt surfaces.
- **Mist** (mist): the reviews section, the "truth" callout, the highlighted comparison column, the quantity row and stepper hover. A barely-pink white, never a field colour.
- **Hairline** (rule): 1px dividers, card borders, dashed receipt lines.
- **Field Stroke** (field-stroke): 1.5px input borders at rest.
- **On-Raspberry Tints** (on-raspberry, on-raspberry-soft): secondary text on raspberry fields (ledes, notes, struck prices, the soft half of the hero headline).
- **On-Deep Tint** (on-deep): secondary text on the composition panel and the footer.
- **Verified Green** (ok-green) and **Error Red** (error): status only. Green marks "0 DA", verified reviews, "yes" in the comparison and order success; error red marks invalid fields with a #FFF6F8 field wash.

### Named Rules
**The Two Faces Rule.** A section is either a raspberry field (selling) or a white panel (informing). There is no third surface colour besides mist for quiet emphasis and deep raspberry for the facts panel.

**The One Yellow Rule.** Butter is the only accent and it always means value or focus: price, free gift, dose fill, hover on the main button, keyboard focus. Never use it for decoration or body text.

**The Achromatic Text Rule.** Text is white or a pink tint on raspberry, ink or soft ink on white. Coloured text on white is limited to raspberry totals, raspberry step numerals and status green/red.

## Typography

**Display Font:** Archivo (variable 100-900, with system-ui fallback)
**Body Font:** Archivo
**Numeral Font:** Archivo Narrow 700 (with Archivo fallback)
**Arabic Font:** Cairo (variable 400-800, Arabic subset only, chained after Archivo in `--sans` so Arabic glyphs fall through to it; used by the order form, `lang="ar" dir="rtl"`)

**Character:** One grotesk at two widths. Normal-width Archivo carries words, from 900-weight monumental headlines to 400-weight text; the narrow cut carries numbers so every price and dose reads like a printed label.

### Hierarchy
- **Display** (900, clamp(2.5rem, 10.6vw, 4.6rem), 0.92, -0.045em): hero headline only, in white on raspberry, broken into stacked lines with the second half in the soft pink tint.
- **Headline** (800, clamp(2rem, 7vw, 3.4rem), 1.02, -0.03em): section h2, balanced wrap.
- **Panel title** (900, clamp(1.35rem, 5vw, 2rem), -0.035em): benefit titles inside the ruled panel.
- **Title** (800, 1.2rem, 1.2): h3 in rows, steps, timeline (1.35rem there), coupon heads.
- **Body** (400, 17px, 1.55): running text; ledes at 1.1rem in soft ink, max 60ch.
- **Label** (700-800, 0.78-0.82rem, 0.04-0.06em, uppercase): table headers, timeline "when" markers, footer headings. Functional captions attached to data, never free-floating above a headline.
- **Numeral** (Archivo Narrow 700, tabular lining, -0.01em): prices (2.6rem in hero, 1.7rem totals), sticker (2.1rem / 2.8rem desktop), month counters (2.2rem), review score (4.4rem), step counters (2.6rem), doses and percentages.

### Named Rules
**The Engineered Digit Rule.** Every quantity on the page, including prices, doses, percentages, counts, ratings and step numbers, is set in Archivo Narrow 700 with `tabular-nums lining-nums`. A number in body Archivo is a bug.

**The No-Serif Rule.** Sans only, at every level. The brand pinned this.

## Layout

Single column on phones with a 20px side gutter (container `min(1160px, 100% - 40px)`; reading measure 780px). Sections breathe at 84px vertical padding, 112px from 980px up; consecutive white sections drop their top padding so the rhythm reads as one long panel. Two breakpoints: 720px (claims ribbon to 4 columns, promises to 4, steps and timeline to 3, form fields to 2, review quotes to 1.25/1/1) and 980px (hero splits to text left and photo right, offer and order become two-column, the composition heading turns sticky, the sticky bar disappears).

Lists are ruled rows rather than cards: problems, facts, promises, FAQ and comparison all sit on hairlines under a heavier 1-2px ink top rule. Below 980px photos break out of the container to full viewport width. A fixed white bottom bar with price and CTA slides up on mobile so the order is always one thumb away; the body reserves 86px for it.

## Elevation & Depth

Mostly flat. Depth comes from field changes (raspberry to white across a crimp edge) and from feathered photo masks, not from stacked surfaces. Shadows exist only on the few objects that are physically "on top" of the sachet: buttons, the sticker, the coupon and the sticky bar. All are soft, negative-spread and tinted with raspberry-black, never neutral grey and never hard offset.

### Shadow Vocabulary
- **Button lift on raspberry** (`0 14px 30px -14px rgba(60,0,15,.8)`): white button on a raspberry field.
- **Button lift on white** (`0 12px 24px -12px rgba(122,10,39,.7)`): raspberry button.
- **Sticker drop** (`0 14px 24px -12px rgba(40,0,10,.75)`): price sticker.
- **Coupon float** (`0 40px 70px -40px rgba(40,0,10,.9)`): order coupon on the raspberry field.
- **Sticky bar** (`0 -14px 30px -20px rgba(60,0,15,.45)`): mobile bottom bar.

### Named Rules
**The Tinted Shadow Rule.** Every shadow is a large, negative-spread raspberry-black blur under a physical object. Cards, rows and panels carry no shadow.

## Shapes

Round and soft at the object level, ruled and square at the information level. Buttons, chips, steppers and tags are full pills (999px). Containers step up in radius with their size: inputs 14px, month tiles 18px, receipt 20px, steps 22px, panels, quotes and the truth callout 24px, coupon 28px. The price sticker is a perfect circle rotated -9deg. Ruled lists have no radius at all.

The signature silhouette is the heat-seal crimp: a 22px strip of 2px horizontal ribbing in the field colour ending in a 14x10px zigzag of triangles, pointing down out of a raspberry field or up into one (`.seal`, `.seal.up`, `.seal.deep`). A dashed 2px perforation line with a scissors icon marks the tear-off coupon.

## Components

### Buttons
- **Shape:** full pill (999px), 60px tall, 30px side padding; 44px in the header, 52px in the sticky bar.
- **White (primary on raspberry):** paper face, raspberry 800-weight label, trailing arrow icon. Hover turns the face butter with raspberry-ink text.
- **Raspberry (primary on white):** raspberry face, white label; hover to raspberry-hi.
- **States:** press scales to 0.97; the arrow slides 4px right on hover; disabled is 0.7 opacity with a progress cursor. Transitions run 180ms on `cubic-bezier(.16,1,.3,1)`.

### Chips
- **Gift chip:** butter pill, raspberry-ink 800 text at 0.74rem, small gift icon. Marks the free third month.
- **Tag on raspberry:** white pill, raspberry 800 text (the "3e flacon offert" tag beside the price).
- **Outline chip on deep:** 1px translucent white border pill with a butter check icon, for "sans" claims on the composition panel.

### Cards / Containers
- **Ruled panel:** 2px ink border, 24px radius, cells divided by 1px ink rules, 2 columns from 720px. Used for benefits; reads like the printed back-of-pack box.
- **Quote card:** white, 1px hairline, 24px radius, 26px 24px padding, raspberry quote-mark icon, label-pink initial avatar, green verified line.
- **Step card:** 1px hairline, 22px radius, raspberry Narrow counter at 2.6rem.
- **Receipt:** white slip on raspberry, 20px radius, lines separated by 1px dashed hairlines, total in 1.7rem raspberry numerals.

### Inputs / Fields
- **Style:** 54px tall, 14px radius, 1.5px field-stroke border, white, 16px text to stop iOS zoom; bold 0.92rem label above. Selects carry a raspberry chevron.
- **Focus:** border to raspberry plus a 4px raspberry halo at 14% opacity.
- **Error:** border to error red, field washed #FFF6F8, an alert icon and message in error red below.
- **Stepper:** white pill with 40px round raspberry +/- buttons around a Narrow numeral, inside a mist quantity row.

### Navigation
- Raspberry header bar: two-line wordmark (Archivo 800 at 1.5rem over an uppercase 0.7rem line) and a compact white pill "Commander" button. No menu; the page is one path.
- **Sticky order bar (mobile only):** fixed white bar, hairline top, tinted shadow, Narrow raspberry price left and a flexible raspberry pill CTA right; slides up 350ms after the hero scrolls away and respects the safe-area inset.

### Price Sticker
Butter circle (104px, 140px on desktop overlapping the photo's top-right corner), raspberry-ink text, rotated -9deg, with uppercase micro-lines around a Narrow price and superscript "DA". On load it settles in from -28deg at 1.25 scale over 900ms.

### Feathered Photo Window
Photos are unframed. A vertical mask fades each image to transparent at top and bottom (per-image percentages, roughly 4-24%); from 980px a horizontal 9% feather is intersected with it. Below 980px the image runs full viewport width. Aspect ratio and object position are set per image.

### Composition Facts Table
On the deep raspberry field: 3px white top rule, uppercase header row, each nutrient as name (800) and Narrow dose on one line, its authorised role in the on-deep tint below, then a 6px translucent track with a butter fill proportional to %VNR and the Narrow percentage at the right. Fills are capped at 100% even when the value exceeds it.

### Order Coupon
White card, 28px radius, coupon float shadow, product thumb plus title head over a hairline, fields, quantity stepper, a ruled summary with the raspberry total, the full-width raspberry button and a green lock note. Above it, the perforation line; on first view the scissors travel the line once (1.6s).

## Do's and Don'ts

### Do:
- **Do** set every quantity in Archivo Narrow 700 with tabular lining numerals.
- **Do** put a crimp edge (`seal` / `seal up` / `seal deep`) at every boundary between a raspberry field and white.
- **Do** keep selling moments on raspberry with a white pill button, and informational content on white with ink text and hairline rules.
- **Do** reserve butter yellow for price, free gift, dose fill, the white-button hover and focus.
- **Do** feather photos into their field with the vertical mask and let them run edge to edge on mobile.
- **Do** use tinted, negative-spread shadows only under physical objects (buttons, sticker, coupon, sticky bar).
- **Do** use stroked 1.8px line icons from the inline SVG sprite, in raspberry on white and label pink or white on raspberry.

### Don't:
- **Don't** use a serif or any second type family.
- **Don't** let pale pink become a field: mist and label pink stay small, never a section background behind a selling moment.
- **Don't** box or frame product photos with borders, white mats or card shadows.
- **Don't** introduce a second accent colour beside butter.
- **Don't** put shadows on rows, panels or quote cards; structure comes from rules and borders.
- **Don't** set numbers in body Archivo or with proportional figures.
- **Don't** add hard offset shadows or square-cornered buttons; objects are soft and round, information is ruled.
