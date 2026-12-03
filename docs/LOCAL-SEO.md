# Local SEO and growth plan

Goal: appear when people in Dhaka search for a chest specialist, e.g.
"best chest specialist in Dhaka", "chest specialist doctor in Dhaka",
"ঢাকার বক্ষব্যাধি বিশেষজ্ঞ", "asthma specialist Malibagh", or the doctor's name.

For these searches Google relies mostly on the **Google Business Profile,
reviews and consistency across the web**. The website supports that with
technical SEO (done) and helpful content (ongoing).

Realistic timeline: name searches within weeks of launch; "condition + Dhaka"
searches in 2–4 months; competitive "best … in Dhaka" searches in 4–6+ months,
with steady reviews and content.

---

## 1. At launch (week 1)

### Google Search Console
1. Add the domain property (search.google.com/search-console). Verify it with
   a DNS TXT record, or paste the HTML tag code into Admin → Settings → SEO →
   "Search Console verification code".
2. Submit `https://your-domain.com/sitemap.xml`.
3. Use URL Inspection → Request indexing for the home page and the 10
   condition pages, in English and Bangla.

### Google Analytics 4
1. Create a GA4 property and copy the `G-…` ID into Admin → Settings → SEO.
2. In GA4 → Admin → Events, mark these as **key events (conversions)**:
   `generate_lead` (serial request sent), `call_click`, `whatsapp_click`,
   `directions_click`.
   The site sends them automatically, without personal data.

### Google Business Profile (most important)
1. Create or claim a profile **for the doctor as an individual practitioner**
   at the chamber address. If Medinova already has a profile, the doctor's own
   profile at the same address is allowed for practitioners.
2. Primary category: **Pulmonologist**. Additional: Doctor, Internist (if it fits).
3. Name: exactly the real name, e.g. "Prof. Dr. A.K.M. Mostafa Hossain".
   Adding keywords to the name breaks Google's guidelines and can get the
   listing suspended.
4. Address, hours (Sat–Thu, 4 PM–9 PM; Friday closed), phone and website must
   match the website exactly.
5. Add the professional portrait, chamber photos (outside, entrance, Lift 5 /
   Room 610 sign) and the services list (the 10 conditions).
6. Copy the "Ask for reviews" link into Admin → Settings → Contact & links →
   Google reviews link, then print the **Review QR poster** for the reception desk.

## 2. Consistency across the web (weeks 1–4)

Use the same name, address and phone everywhere:

- Medinova Malibagh's website and Facebook page (ask them to link to the doctor's site)
- The doctor's Facebook page / YouTube channel descriptions
- Bangladeshi doctor directories and hospital listings that already list the doctor
  (correct any old phone numbers or chambers)
- The NIDCH, DMCH alumni or professional society pages where profiles exist

## 3. Reviews (ongoing)

- Reception asks satisfied patients, once, to scan the QR poster.
  **Never** offer anything in return, and never write reviews for patients:
  that breaks Google's rules and can remove all reviews.
- Reply to Google reviews politely, without mentioning any medical details.
- Copy good reviews to the website only with written consent (Admin → Patient reviews).

## 4. Content (monthly)

- Publish 2–4 articles a month, Bangla first. Four drafts are ready in
  Admin → Health articles: inhaler technique, Dhaka air pollution, COPD from
  cooking smoke, TB myths.
- Topic ideas:
  - seasonal: winter asthma, dengue season fever, smog days
  - patients' common questions from the chamber
  - "when to see a chest specialist"
- Every article needs the doctor's review date before publishing; this
  medical-review signal (E-E-A-T) matters for health topics.
- Share each article on the Facebook page with a link back to the site.

## 5. Monthly check (30 minutes)

| Where | Look at |
|---|---|
| Search Console → Performance | Queries, clicks and position for the target searches; pages with many impressions but few clicks (improve their titles) |
| Search Console → Pages | Any page not indexed, and why |
| GA4 → Key events | Serial requests, call clicks, WhatsApp clicks, by page |
| Google Business Profile → Performance | Calls, direction requests, review count and rating |
| Email "Website report" (1st of the month) | Serial requests and how staff handled them |

## About "best"

The site does not call the doctor "the best" in visible text; let the doctor
confirm whether that is acceptable under BMDC's code of conduct. Ranking for
"best chest specialist in Dhaka" comes from reviews, reputation and relevance,
not from the word itself. If approved, it can be added to the SEO titles in
Settings → SEO without any code change.
