# Website Audit — ibk.unr.am

> Note: after the audit, the client requested a complete public UI redesign. The content, routes, and assets documented here remain the source of truth; the current visual system is documented in `design-system.md`.

Audit date: 2026-12-11
Reference URL: <http://ibk.unr.am/>
Canonical URL: <https://widi.unram.ac.id/>
Repository: `ibk-personal-website` (Laravel 13 + Livewire 4 + Flux + Tailwind 4)

## 1. Summary

The reference website is the academic website of **Ida Bagus Ketut Widiartha, S.T., M.T., Ph.D.**, a lecturer and researcher in the Department of Informatics Engineering, Faculty of Engineering, University of Mataram, Indonesia.

The site is a **static export served without JavaScript**. No `<script>` element is present in any crawled page. A companion stylesheet (`site.css`) explicitly hides controls that require JavaScript (theme toggle, copy-e-mail, research/publication/gallery toolbars). All remaining interactions are implemented with CSS (`:hover`, `:focus-within`, `:target`, `<details>`).

The site was designed and built by `kitacode.dev` (Kevin Adiwiguna) as recorded in the page metadata.

## 2. Crawled surface

| Page | HTTP | Notes |
|---|---|---|
| `/` | 200 | Homepage |
| `/about/` | 200 | Biography, education, experience, awards |
| `/research/` | 200 | Research areas, 10 projects, 7 IP records |
| `/publications/` | 200 | 19 publications |
| `/teaching/` | 200 | 4 course groups / 16 courses / 8 supervision themes |
| `/community/` | 200 | 2 community projects |
| `/international/` | 200 | Timeline with 6 activities |
| `/gallery/` | 200 | 8 archive entries |
| `/contact/` | 200 | Institutional contact details |
| `/404.html` | 200 | Custom "Page not found" page (served for unknown documents by the static host as plain Apache 404) |
| `/admin`, `/login`, `/blog`, `/articles`, `/projects`, `/portfolio` | 404 | Do not exist |
| `/sitemap.xml` | 200 | Lists the nine content pages |
| `/robots.txt` | 200 | `Allow: /`, points to `https://widi.unram.ac.id/sitemap.xml` |
| `/manifest.webmanifest` | 200 | PWA metadata, theme `#eae5da`, standalone |

## 3. Content and information architecture

- Navigation: Home · About · Research · Publications · Teaching · Activities (dropdown: Community Engagement, International Activities, Gallery) · Contact. Primary CTA: "Let's talk".
- Footer: University of Mataram logo, name, role, Explore links, Academic profiles (Google Scholar, Scopus, ORCID, SINTA, ResearchGate), Contact block, copyright, `kitacode.dev` credit.
- Language: English (`lang="en"`), Indonesian content appears only in publication titles.
- Tone: academic, personal, restrained, editorial.

## 4. Functional observations

- **No contact form.** The Contact page states: "This website does not use a contact form. Email is the intentional contact channel." Contact is via `mailto:widi@unram.ac.id`, Google Maps, and academic profiles.
- **No blog/articles** section exists.
- **No standalone project detail pages.** Project cards link to in-page anchors on `/research/`.
- **No search/filter functionality in the static build.** Search inputs and toolbars exist in the markup but are hidden by `site.css`.
- **No lightbox** on the gallery; all captions are always visible.
- **Theme** follows `prefers-color-scheme`; the manual toggle is hidden.
- All pages contain the same header/footer and a floating glass navigation bar.

## 5. Visual identity

- Editorial serif display type (Instrument Serif) combined with Inter for UI/body text.
- Warm paper background (`#eae5da`), dark ink (`#2d2b26`), copper accent (`#93491f`), jade secondary (`#496b61`).
- Dark scheme uses near-black backgrounds and a lighter copper accent (`#f0a065`).
- Floating glass navigation, soft large shadows, fine 1px rules, generous whitespace.
- Research/activity illustrations are custom geometric SVGs, not stock photos.

## 6. Technical limitations recorded

- Some editable metadata is intentionally omitted by the source site when unverified (DOI, author lists, citation counts).
- Only one authentic photograph (the profile portrait, plus two additional portrait variants) exists; project/activity images are labelled illustrations.
- Outbound academic profile pages (Google Scholar, Scopus, ORCID, SINTA, ResearchGate) were not crawled; they are external references only.
- The source is a static export; no administrative API or dynamic content source is exposed.

## 7. Reconstruction scope

Reconstruct the nine public pages and the 404 page, preserve the design system and content hierarchy, and add a database-driven Laravel CMS at `/admin` covering every content area that exists on the public site. Blog, article taxonomy, and contact messages are intentionally **not** implemented because they do not exist in the reference.
