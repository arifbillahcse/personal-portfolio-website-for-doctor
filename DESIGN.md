# Design system (v3)

Direction: **quiet authority**. A senior chest specialist's practice, not a
hospital chain or a health app. Warm ivory paper, the client's deep navy, one
fine brass accent, an editorial serif, hairline rules instead of tinted boxes,
and generous space. Calm and premium; nothing shouts except the booking button.

v3 keeps the v2 palette and type and adds **structure**: a few signature shapes
repeated on purpose, so every section has its own layout instead of a row of
identical cards.

The tokens live at the top of `public/assets/css/site.css` (`:root`). Pages use
the token names, never raw values.

## Signature shapes

| Shape | What it is | Where |
|---|---|---|
| **Arch** | Rounded top, soft bottom (`--arch`) | Inner-page banner |
| **Print on a block** | Tall `--r-lg` portrait with a night block set off down-right behind it, a vertical brass label down the block's edge | Hero portrait |
| **Seal** | Round brass-ringed badge with text around it, slowly turning | Hero portrait (fellowship, the breathing chest inside), inner-page banner (specialty) |
| **Hairline index** | Numbered rows (01, 02 …) on hairlines, no boxes | FAQ, services page symptom index |
| **Plate** | Anatomy plate on a full-width night section: breathing glass lungs in three rings, labels down both sides with brass leader lines and dots | Services (homepage and services page) |
| **Ticker** | Slow horizontal band of qualifications (abbreviation + full title) | Under the hero |
| **Night panel** | `--night` block with a large curved corner (88–240px radius) | Inner-page banner, videos, booking info, footer |
| **Visit pass** | Details and live map joined by a dashed, notched seam | Chamber |
| **Orbit** | Round picture in a brass ring with numbered nodes and a travelling brass arc | Homepage "What to expect" |

The lung drawing (`svg[data-lungs]`) and its fuller sibling, the chest drawing
(`svg[data-chest]`: ribs, collarbones, sternum, lungs with the bronchial tree,
trachea, diaphragm; inside the homepage About seal and, as `data-chest="mini"`, the
hero seal) are the only illustrations. Both are generated in `site.js`, draw themselves
in on reveal and breathe. The mini chest (about 42px wide) has a shorter, bolder
bronchial tree with navy tips, no trachea rings and heavier strokes, so it still reads
at that size.

## Color

| Token | Value | Role |
|---|---|---|
| `--paper` | `#FBFAF7` | Page background |
| `--white` | `#FFFFFF` | Cards, form, header |
| `--sand` | `#F4F0E8` | Alternate sections and inner-page bands |
| `--mist` / `--sage` | `#EEF2F5` / `#EDF2EC` | Quiet tints (legacy aliases `--sky`, `--mint`) |
| `--line` | `#E6E0D4` | Hairlines on light backgrounds |
| `--line-dark` | `rgba(255,255,255,.12)` | Hairlines on night |
| `--ink` | `#13263A` | Body text |
| `--muted` | `#5D6A77` | Secondary text (5.3:1 on paper) |
| `--navy` | `#083D73` | Brand (client decision): headings, links, brand mark, selected states |
| `--night` | `#0A1F35` | Night panels, top bar, footer |
| `--night-2` | `#0F2A47` | Raised surface on night |
| `--green` | `#11683F` | Booking actions only (6.8:1 with white) |
| `--green-hover` | `#0C5331` | Booking hover |
| `--brass` | `#A8834A` | Decoration only: rules, numerals, dots |
| `--brass-ink` | `#86652F` | Brass small text on light backgrounds (5.1:1 on paper) |
| `--brass-light` | `#D8BC86` | Brass text and rules on night (9:1) |
| `--red` | `#C0392B` | Errors and the service page's urgent-help notice |

## Typography

- **Display:** Fraunces (variable, optical size 9–144), weight 400–500; the last
  word of a key heading is set in italic or brass (the hero surname, inner-page
  banner titles). The hero name is the exception (client asked for a bolder
  name): the English name is Bitter 700, an even-stroke serif ("Hussain" in its italic),
  sized so "A.K.M. Mustafa" stays on one line; Bangla keeps Hind Siliguri. Bangla uses Hind Siliguri 600/700 for headings.
- **Body:** Inter 400/500/600. Bangla: Hind Siliguri, line height 1.75.
- **Scale:** 12 (eyebrow, uppercase, 0.18em tracking) · 14 (meta) · 16 (body)
  · 18 (lead) · 22–26 (row and card titles, serif) · clamp 34–56 (section
  titles) · clamp 46–92 (hero name).
- Lines of body copy stay within 60–70 characters.

## Spacing and layout

- 8px base: 8, 16, 24, 32, 48, 64, 96, 128. `--gutter` clamp 16–32px.
- Sections: `--section` = `clamp(88px, 10vw, 144px)` top and bottom.
- Content width 1200px. Most sections use a **split head**: title on the left,
  lead or action on the right, aligned to the bottom.
- Breakpoints: 1180 (nav folds into the menu) · 1100 · 960 (single column,
  hero portrait goes under the copy, chamber card under it) · 720 (phone; fixed Call /
  Serial bar) · 520 · 380.

## Shape and depth

- Radius: `--r-sm` 8px (inputs, day chips) · `--r` 14px (cards) · `--r-lg`
  24px (form, map) · `--r-xl` 36px (large panels) · pill for buttons ·
  `--arch` for the arch shape.
- Shadows: `--shadow-sm` (hover lift), `--shadow-md` (seal, status card, chamber
  pass, article hover), `--shadow-lg` (booking block, About profile portrait). No
  colored glows.

## Sections

- **Hero ("Editorial"):** all on paper. Copy: eyebrow, "Prof. Dr." prefix, two-line
  name with the surname in brass, short bio with a brass side rule, Book + "Call for
  a serial", then three facts on hairlines (the first two fellowships, "FRCP" over
  "Edin", and the first position marked *Highlight on homepage*, "Director" over
  "Former · NIDCH"). Portrait: a tall print (`--r-lg`) on a night block set 44px
  (phones 28px) down and to the right, the lungs drawn in its corner and a vertical
  label ("Respiratory medicine · Dhaka") down its right edge; the turning seal
  (English fellowship title in both languages round the ring, the mini chest inside,
  drawn in once the seal has faded in, then breathing; paused off screen) on the
  top-left corner, the live
  chamber card on the bottom-left (under the print on phones). The block slides
  out from behind the print as it comes in. Qualification ticker underneath.
- **What to expect (sand, homepage, after the hero):** about one screen tall, on `--sand` with a
  soft white glow top right and a brass one bottom left, so it reads apart from the night
  Services plate below. Navy heading and step titles, muted text, brass numbers. Left: the
  heading and lead, then the four steps two by two (one column at 380px and below). Each step
  opens with a brass italic number and a hairline, then a serif title and one or two lines of
  text; below them the green "Request a serial" button and a "View the gallery" text link.
  Right: the **orbit**, a round picture inside a brass ring with a dashed inner ring that turns
  very slowly and a numbered node per step on the ring (kickers such as "Before you come" as
  corner labels from 961px up). site.js walks the active step round the ring every 5.2s: a brass
  arc grows from node 01 to the active node with a glowing head (`--sweep`, a registered
  property, so it animates), the node fills navy, the picture cross-fades and the matching step
  lights up while the hairline after its number fills (the time left). Pointing at a step turns
  the ring to it; the walk pauses while the pointer is on the ring or focus is in the section,
  stops after three rounds, and stops for good when someone clicks a node. Step one's picture is
  a white serial ticket (tear-off notches, the real chamber name and hours, the number counting
  up to 12, a green "Confirmed by phone" stamp) over breathing brass rings on navy; steps two to
  four are photos from `public/assets/img/visit/`. On entry the picture grows in and the nodes
  pop in one by one. Below 960px it is one column: heading, orbit (400px, 300px on phones, no
  labels), steps, button. The orbit is decorative (`aria-hidden`); the list carries the content.
  With reduced motion nothing moves on its own. Text: `site.visit` in both language files.
- **Services ("Plate"):** a full-width night section (the content keeps to
  1200px), the one dark block between the sand "What to expect" above it and the
  sand About below. On the services page the symptom index (paper) sits between
  the banner and the plate, so the two night panels never meet. On the homepage the eyebrow, title and lead sit centred inside it; on the
  services page the banner carries them. At the centre, in three rings (the outer
  dashed and turning very slowly), **glass lungs** built by site.js into
  `[data-lungs3d]`: the five lobes (three right, two left with the cardiac notch)
  in lit rose-gold glass over a glowing bronchial tree, a ringed trachea above.
  They breathe (6.4s: the lungs swell, light runs down the airways a level at a
  time, the alveoli spark), and every third breath, or while the pointer is on
  them, the lobes part along their fissures to show the airways and come back.
  On first view they come together from that open state. Each lobe is its own
  layer, so the lighting filter is painted once and the motion is transform and
  opacity only; it runs only while on screen, and with reduced motion it stays
  still and closed. "10 conditions · one specialist" sits under it
  (`site.services.plate_caption`, Bangla digits in Bangla).
  The services run down both sides, the larger half on the left (one list each,
  numbering carried on): icon in a brass ring, number, title, summary, and a
  brass leader line ending in a dot that points in. Hover or focus fills the
  ring brass, turns the title brass and makes the dot glow; the labels slide in
  from their side. Below 960px the lungs sit on top (300px, 240px on phones)
  and the labels form two columns on tablets and one on phones, with hairlines
  and no leader lines.
- **Symptom index (paper, services page only, between the banner and the plate):**
  "Start with a symptom" / "What are you *feeling?*". On the left (sticky beside
  the list on wide screens) the head and a white note with a warning icon on when
  to go to emergency instead of waiting for a serial. On the right a two-column
  hairline index of eight common symptoms, numbered in brass italic (Bangla
  digits in Bangla), each with the conditions it is often linked to as small
  links: the service icon in a brass disc and the title; on hover the disc turns
  navy and the title underlines. The symptom → service map is
  `config('site.symptom_index')` (slugs, taken from each service's "Common
  symptoms"); labels are `site.symptom_index` in both language files. Unpublished
  or missing services are skipped and a symptom left with none is hidden; with
  none at all the section is left out and the banner meets the plate again.
  Below 1100px the head and the note sit side by side above the list; on phones
  everything is one column.
- **About ("Breath", on sand):** left, the eyebrow, the title with the last two
  words in brass italic (colour only in Bangla), the standfirst (first paragraph
  of the bio), the qualifications as pill chips (degrees then fellowships, the
  bracketed part in small brass italic: "MD *(Chest)*"), the BMDC number in brass
  once set, and blue + ghost buttons (the copy takes .95fr, the visual 1.1fr).
  Right, a box that fills its column (540px at most once stacked; its shape fixed
  by `aspect-ratio: 585 / 610`, so everything inside is sized in percentages and
  scales together): the About photo, big, in a rounded frame (`--r-xl`, a sand
  gap and a brass ring; 84% x 90% of the box, about 483 x 540 on desktop and
  300 x 336 on a 390px phone). On its top-right corner sits the seal (34% of the
  box's width, about 196px on desktop; 36% on phones, about 129px at 390px): a sand disc whose ring of brass text ("Respiratory medicine •
  Chest specialist", twice round in Bangla) turns slowly around the chest drawing,
  drawn in heavier brass lines at this size. The text is fitted to its circle by
  `site.js` (`textPath[data-ring]`) once the fonts load, so neither language ends
  up strung out or cut off. The brass "years of practice" disc sits on the
  photo's left edge once "In practice since" is set. The chest
  draws in, then breathes (lungs swell, diaphragm drops, air runs down the
  trachea, the airway tips pulse). Under a hairline label "Areas of expertise",
  the first six services (admin order) as white tiles linking to their pages,
  each icon animated (`<x-service-icon animated>`, classes `.icon-live .i-*`:
  the virus turns, cough waves ripple, air runs through the COPD and bronchi
  lines, the droplet's water sways, the lungs breathe); on hover the icon disc
  turns navy. Six tiles a row, three below 1100px. Below 960px the photo and seal
  come first, then the copy. The seal, chest and icons pause off screen (`[data-motion]`
  gets `.in-view` from site.js) and stand still under reduced motion.
  The photo is the admin's "About" upload, else the bundled
  `assets/img/about-photo.webp`.
- **Honours & recognition (night, homepage before the chamber; About before the
  career):** split head (title with the last two words in brass italic, lead and a
  "See all photos" link on the right). Left, a stage: the active photo contained on
  a blurred, darkened copy of itself, an inset brass hairline, and the mark (FRCP,
  2012…) with the title and place in a caption over a dark gradient. Right, a ruled
  roll of seven honours (mark in brass italic, title, place, small thumb); hover or
  focus swaps the stage with a short fade, the active row gets a brass left rule.
  The stage opens the lightbox. Below 960px the stage hides and the roll becomes a
  horizontal scroll-snap rail of photo cards. Photos and words live in
  `app/Support/Honours.php`; all ten also head the gallery page.
- **Chamber:** visit pass with live status, address, hours, week strip (today
  highlighted), serial numbers (the main chamber adds the landlines as chips under
  a "Telephone" label), and the Google map.
- **Videos (night):** first video large (2×2), the rest around it.
- **Booking:** night info panel with three numbered steps and the call box
  ("Call for serial & appointment" with a phone icon, the two mobiles large, then
  the landlines as small outlined chips under a "Telephone" label), beside the
  white form card.
- **Patient stories (paper, after the booking form; the homepage has no FAQ,
  which lives on `/faq` and the chamber page):** left, the eyebrow, "What
  patients say", a line saying reviews are shared with permission, the average
  rating (a large light numeral, five brass stars filled to the average, "from N
  rated reviews") between hairlines, and blue "All reviews" + ghost "Read reviews
  on Google" buttons. Right, one review at a time in a single white card
  (`--r-xl`, soft shadow, no stacked cards or rules): a brass quotation mark top
  left level with the stars top right, the quote in light Fraunces (17-20px) or
  Hind Siliguri for Bangla reviews, a navy initial disc with the name and
  source. With two or more, a footer row holds a dot per review (the active one
  a brass pill that fills while the card waits) and round previous/next buttons;
  it turns every 7s, holding on hover or focus, off screen, in a background tab
  and under reduced motion, and a swipe turns it on
  touch screens. Only consented, published reviews (up to eight) appear. Until
  the first one is published, five sample cards (lang `reviews.samples`) turn in
  the same card, each with a brass-outlined "Sample review" tag where the stars
  go and no rating, source or average; the aside then asks "Have you visited the
  chamber?" with one button: Google review when the link is set, else WhatsApp,
  else a call to the first phone. `site:check` warns while samples show.
- **Footer:** night background with a brass hairline at the top. First a closing
  call: the "Serial & appointment" eyebrow, "Call for a serial, *or book online.*"
  in light serif (the second half in brass italic), and the chamber hours with
  the closed days; on the right the green "Book online" button and "Or call for a
  serial" over the first mobile number (a brass underline draws in on hover).
  Under a hairline, four ruled columns: Visit (chamber, room, address, directions),
  Call (mobiles and landlines in two columns of tabular figures), Explore (links),
  Follow. Follow opens with the Facebook page card: the round portrait in a slowly
  turning blue-and-brass ring with a Facebook badge, the name in the serif,
  "Facebook page", and a full-width Follow button in Facebook blue `#0866FF`
  (4.8:1 with white); an offset brass outline behind; on hover the card lifts and
  a like and a heart float up. It links to the admin's "Facebook page" setting
  and is hidden when that is empty. YouTube, Google reviews and the chamber
  website follow as icon links. Below 1100px the columns go two by two, below
  960px one under another with hairlines; on phones the Book button is full width.
- **Service page:** after the banner, an editorial lede (an "Overview" label and
  "On this page" links on the left, the opening paragraph as a large serif
  standfirst on the right); the symptoms as a night panel (service icon,
  heading, Book / Call buttons, numbered symptoms in two columns); "Your care,
  step by step" on sand with each `<h2>` section of the body as a numbered
  chapter card (brass italic number, check-ring list); a red-tinted notice for
  a closing "Get urgent help" paragraph; and the other conditions as a hairline
  icon grid that turns night on hover. `App\Support\ServiceBody` splits the
  admin's rich text into these parts; a body without `<h2>` stays one article.
- **About profile:** portrait in an arch with an offset brass outline on the
  left; on the right the heading, the bio (first paragraph as a serif
  standfirst), a name-plate sign-off (name in italic, then the qualifications
  line MBBS · DTCD · … in brass small caps) and Book / Call buttons. Below it,
  the career journey.
- **Inner-page banner:** night panel with a curved bottom-left corner and three
  slowly breathing brass rings. Breadcrumb, title with its last word in brass
  italic, lead, then a hairline and a meta row (live chamber status + "Call for a
  serial"). On the right, an arch with a brass outline holding the lung drawing
  (or the service's own icon on a service page) and a turning specialty seal.
  Below 960px the arch is hidden. The corner shows the next section's colour
  (sand or night) so there is no seam. Used on the pages without a variant
  (service and article pages, gallery, reviews, booking, serial pages).
- **Banner variants** (`'variant' => …` on the page-hero include; one partial
  each in `partials/page-hero/`, the words shared in `copy.blade.php`). Same
  breadcrumb, title, lead and meta row; a different picture per page:
  - *portrait* (About): sand, no corner. The name in up to 104px Fraunces (72px
    Hind Siliguri), each word rising out of its own clipped line. The About photo
    in a 340 × 450 arch that wipes up into view and zooms slowly, a brass outline
    offset 16px, the specialty seal on its left edge. The credentials ticker runs
    along the foot (decoration: `aria-hidden`, the page lists them in full).
  - *xray* (Services): the chest on a lightbox film (brass clip, R marker, PA,
    ruler ticks). The film flickers on, the chest draws in pale blue, and a brass
    scan line sweeps down every 4.6s. Caption with a pinging dot.
  - *photo* (Chamber): the consultation photo over the right two thirds, slowly
    drifting, under a night gradient, with a brass light sweep. Two glass chips
    read the main chamber from the admin: name and branch, room and building.
    Below 960px the photo fills the top and only the first chip stays.
  - *album* (Gallery): night, with three honours photos as taped prints dealt in
    one after another and floating slowly, and a chip counting all the photos on
    the page (honours plus uploads). On phones the prints sit above the words.
  - *air* (FAQ): a canvas. Brass specks stream down the trachea into a
    seeded bronchial tree and light the air sacs, fast while breathing in, a
    trickle out (6s cycle). On phones it sits faint behind the words. Before the
    night videos section the corner is drawn as a brass hairline.
  - *breath* (Health tips): a guide circle (in 4s, hold 1s, out 5s) with the word
    and a countdown, and the same breath as a monitor trace scrolling along the
    foot with a dot at the cursor.
  Loops run only while the banner is on screen; with reduced motion each shows
  a finished still (the canvas and trace draw one frame).

## Components

- **Buttons:** pill, 52px (44px small). Primary = green (booking only).
  Secondary = navy solid. Quiet = transparent with a navy hairline; on night, a
  white hairline. Hover darkens; focus shows a 3px navy ring.
- **Eyebrow:** 28px brass rule, then the label in small caps.
- **Status pill:** dot + text, green dot when open; updated live by `site.js`.
- **Inputs:** white, `--line` border, 10px radius, navy focus ring.
- **Navigation:** text links with a brass underline on hover and on the
  current page; booking button on the right; menu button below 1180px.

## Motion

- Reveal on scroll (`[data-reveal]`, `[data-stagger]`), lung, chest and icon
  line drawing, the turning hero seal with its breathing chest, the ticker, the turning patient stories, the
  "What to expect" orbit, and the homepage About seal (turning text around the breathing
  chest) with the animated expertise icons.
- Everything stops under `prefers-reduced-motion`; the ticker then shows as a
  static row and the patient stories turn only by hand.

## Imagery and icons

- One outline icon set (`x-ui-icon`, `x-service-icon`), 1.5px stroke, navy
  on light, brass-light on dark. No emoji, no filled icon tiles.
- One portrait, always in the arch. The homepage About photo is the doctor at
  work (not the portrait), big in a rounded frame with the chest seal on its corner.
- The "What to expect" photos are three different scenes (consultation,
  examination, ward round), none of them the About photo, so no picture
  appears twice on the homepage.
