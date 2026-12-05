# Design system

Direction: **quiet authority**. A senior chest specialist's practice, not a
hospital chain or a health app. Warm ivory paper, the client's deep navy, one
fine brass accent, an editorial serif, hairline rules instead of tinted boxes,
and generous space. Calm and premium; nothing shouts except the booking button.

The tokens live at the top of `public/assets/css/site.css` (`:root`). Pages use
the token names, never raw values.

## Color

| Token | Value | Role |
|---|---|---|
| `--paper` | `#FBFAF7` | Page background |
| `--white` | `#FFFFFF` | Cards, form, header |
| `--sand` | `#F4F0E8` | Alternate sections (about, videos, inner-page bands) |
| `--line` | `#E6E0D4` | Hairline borders and dividers on light backgrounds |
| `--ink` | `#13263A` | Body text |
| `--muted` | `#5D6A77` | Secondary text (5.3:1 on paper) |
| `--navy` | `#083D73` | Brand (client decision): headings, links, brand mark, selected states |
| `--night` | `#0A1F35` | Dark sections: credentials, appointment, footer, top bar |
| `--green` | `#11683F` | Booking actions only (6.6:1 with white) |
| `--green-hover` | `#0C5331` | Booking hover |
| `--brass` | `#A8834A` | Decoration only: rules, numerals, quote marks, timeline dots |
| `--brass-ink` | `#86652F` | Brass-colored small text on light backgrounds (4.9:1 on paper) |
| `--brass-light` | `#D8BC86` | Brass text and rules on dark sections |
| `--red` | `#C0392B` | Errors and the emergency note |

`--sky`, `--mint` and `--soft` remain as aliases for quiet tints (mist, sage
mist, sand) so older components follow the palette.

## Typography

- **Display:** Fraunces (variable, optical size 9–144, roman and italic),
  weight 400 for headings, italic for the one emphasised word in a heading.
  Bangla uses Hind Siliguri 600/700 for headings.
- **Body:** Inter 400/500/600. Bangla: Hind Siliguri.
- **Scale:** 12 (eyebrow, uppercase, 0.18em tracking) · 14 (meta) · 16 (body)
  · 18 (lead) · 22 (card titles, serif) · clamp 34–56 (section titles) ·
  clamp 46–92 (hero name). Body line height 1.65; headings 1.05–1.2.
- Lines of body copy stay within 60–70 characters.

## Spacing and layout

- 8px base: 8, 16, 24, 32, 48, 64, 96, 128.
- Sections: `clamp(88px, 10vw, 144px)` top and bottom; inner pages a little less.
- Content width 1200px; text columns 68ch.
- Section heads sit left with an eyebrow (brass rule + small caps label), a
  serif title, and a lead; the chamber head is the only centred one.

## Shape and depth

- Radius: `--r-sm` 8px (inputs, day chips, tags) · `--r` 14px (cards) ·
  `--r-lg` 24px (form, map, large panels) · pill for buttons.
- Shadows: `--shadow-sm` (hairline lift) for cards on hover and floating
  badges; `--shadow-lg` only for the portrait and the form. No colored glows.

## Components

- **Buttons:** pill, 52px (44px small). Primary = green (booking only).
  Secondary = navy solid. Quiet = transparent with a navy hairline; on dark
  sections, a white hairline. Hover darkens; focus shows a 3px navy ring.
- **Eyebrow:** 28px brass rule, then the label in small caps.
- **Cards:** white, `--line` border, `--r`, no shadow at rest; on hover the
  border turns navy-tinted and the card lifts 4px.
- **Service card:** outlined icon in a hairline circle, serif title, italic
  brass number, "Learn more" link.
- **Credentials line:** degrees as text separated by small brass dots, not boxes.
- **FAQ:** editorial list separated by hairlines, serif questions, thin plus.
- **Inputs:** white, `--line` border, 10px radius, navy focus ring.
- **Navigation:** text links with a brass underline on hover and on the
  current page; booking button on the right.
- **Footer:** night background, brass hairline at the top, three lists.

## Imagery and icons

- One outline icon set (`x-ui-icon`, `x-service-icon`), 1.5px stroke, navy
  on light, brass-light on dark. No emoji, no filled icon tiles.
- The portrait sits in an arch with a brass hairline offset frame.
- The lung drawing and the airflow lines are the only illustration; airflow
  lines are hairlines at low contrast and never cross text on phones.
