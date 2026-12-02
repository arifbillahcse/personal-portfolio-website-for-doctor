# Phase 1 — Homepage design prototype

Static prototype of the homepage for **Prof. Dr. A.K.M. Mostafa Hossain**
(chest, asthma & medicine specialist). It exists to get the client's approval
on look, layout and motion **before** the Laravel build (Phase 2+).

## View it

- `index.html`: open in a browser (uses `assets/`).
- `standalone.html`: a single self-contained file to send to the client.
  Rebuild it after any change with `python3 prototype/build-standalone.py`.

## What's in it

- Client palette (navy primary, green CTAs). The CTA green is darkened from
  `#138A3F` to `#127F3A` so white button text passes WCAG AA (5.09:1).
- "Breath" motif: a bronchial-tree lung drawing that draws itself and breathes,
  breathing rings behind the portrait, and airflow lines in the hero.
- English ⇄ বাংলা toggle (choice remembered per browser).
- Live "chamber open / closed" status in Asia/Dhaka time, with today highlighted.
- Serial request form with Bangladeshi mobile number validation and a Friday
  block (front-end only; Phase 4 adds the backend).
- Phone action bar (Call / WhatsApp / Serial), mobile menu, FAQ.
- Respects `prefers-reduced-motion`; works without JavaScript (content visible).

## Placeholders to replace with client material

| Item | Status |
|---|---|
| Portrait | Cropped from the Medinova flyer, so low resolution. Needs a professional photo. |
| Videos | Sample titles. Real YouTube/Facebook links go in the admin panel. |
| Reviews | Clearly marked samples. Only consented, real reviews go live. |
| WhatsApp | Assumed to be 01790 11 88 55. Confirm. |
| Biography and career years | Written only from flyer facts. Needs the doctor's CV. |
| Map | Illustration plus a Google Maps directions link. |
