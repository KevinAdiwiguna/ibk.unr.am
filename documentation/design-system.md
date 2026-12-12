# Design System — Public Site

The public site uses a light "paper" canvas with bento cells, a cobalt accent and mono micro-labels. The layout language follows the sibling academic site `jh.unr.am`; all content, routes and CMS fields are unchanged.

## Direction

- Paper canvas, thin warm-grey rules, rounded cells (`20px`), subtle elevation on hover.
- Sans display type (Geist) with tight tracking; mono labels (IBM Plex Mono) for metadata.
- One dark surface is reserved for the contact/CTA block and the activity cards; everything else is light.
- Motion is additive: reveal, parallax, counters, magnetic buttons, view transitions. Everything is disabled under `prefers-reduced-motion`, and the site is fully usable without JavaScript.

## Colour tokens

### Light

| Token | Value |
|---|---|
| `--bg` | `#f7f6f2` |
| `--bg-2` | `#efeee8` |
| `--bg-3` | `#e6e3dc` |
| `--cell` | `#fbfaf7` |
| `--cell-hover` | `#fffefb` |
| `--fg` | `#202124` |
| `--fg-soft` | `#3f4145` |
| `--muted` | `#777a82` |
| `--line` | `#e6e3dc` |
| `--line-strong` | `#d5d0c5` |
| `--accent` | `#2455d6` |
| `--accent-2` | `#1c41a6` |
| `--accent-on-dark` | `#a9bcff` |
| `--night` | `#202124` |
| `--paper` | `#f7f6f2` |

### Dark

| Token | Value |
|---|---|
| `--bg` | `#0e0f12` |
| `--bg-2` | `#16181d` |
| `--cell` | `#14161b` |
| `--fg` | `#e9e7e2` |
| `--muted` | `#989ba3` |
| `--line` | `#262a31` |
| `--accent` | `#7d9bff` |
| `--accent-on-dark` | `#7d9bff` |

The palette is exposed in the admin under **Appearance** (accent, background, colour mode), so the site owner can retune it without a build.

## Typography

- **Display and UI:** Geist (variable, self-hosted in `public/fonts/geist`).
- **Labels and metadata:** IBM Plex Mono 400/500 (self-hosted in `public/fonts/ibm-plex-mono`).
- Display sizes: hero `clamp(2.5rem, 5.4vw, 4.2rem)`, page title `clamp(2.4rem, 5vw, 3.9rem)`, section title `clamp(1.6rem, 2.6vw, 2.15rem)`.
- `.eyebrow` is a mono uppercase label; italic emphasis in CMS headings renders upright and inherits the text colour.

## Layout

- Shell width `82rem` with `clamp(1.25rem, 3vw, 2rem)` gutters (same measure as the reference site).
- Sections are separated by whitespace only (`clamp(2.5rem, 4vw, 3.25rem)` block padding); full-bleed background bands are gone, so contrast comes from cells.
- Section headers: mono label (`01 / Research`) above the title on the left, description and inline link on the right, baseline-aligned.
- Hero: 12-column grid, text cell spans 7, portrait spans 5, meta row split into two columns.
- Research cards: 5 / 4 / 3 column spans for the first row, 4 / 4 / 4 afterwards.
- Project cards: 6 / 3 / 3 span pattern; media grows to fill each card so bento rows align.
- Footer: three columns (identity, sections, profiles) with the name as a normal lockup, not a display headline.

## Theme

- Light and dark tokens are both defined in `site.css`; the admin **Appearance** setting chooses the default (auto / light / dark).
- The navbar (desktop and mobile) has a sun/moon **theme toggle** that writes `localStorage.theme`, applied before first paint by an inline script in `partials/site-head.blade.php`.
- The toggle swaps `.theme-dark` / `.theme-light` on `<html>` and sets `data-theme` for the icon state.

## Components

| Component | Notes |
|---|---|
| `navbar` | Floating pill with translucent paper background; active item is a cobalt tint pill. |
| `hero` | Two bento cells: name/lede/actions cell and portrait cell, plus a scroll rule. |
| `affiliations` | Optional logo strip rendered only when `assets/images/logos/affiliations-strip.{png,webp,jpg}` exists. |
| `profile-rail` | Horizontal rail of academic profile links. |
| `section-head` | Index label, title and right-aligned description, separated by a hairline. |
| `research-list` | Three-column bento cards with hover lift and image preview on fine pointers. |
| `project-list` | Two-column cards with rounded media and tag chips. |
| `timeline` | Vertical rail with dots, mono years and sans titles. |
| `pub-row` | Year / title / tags row list. |
| `activity-panel` | Dark image card with scrim so copy remains readable. |
| `cta` | Dark rounded block inset in the paper canvas. |
| `footer` | Light footer with a serif-free name lockup and four link columns. |

## Illustrations

All bundled SVG illustrations (`public/assets/images/research`, `activities`, `gallery`) share one palette so they work on both themes:

- transparent background (no paper-coloured box),
- line work `#7c8698`, secondary `#a7aebc`, accent `#4f6ef7`,
- consistent 800×500 viewBox and 1.2–1.8 stroke weight.

Cards give them a tinted media panel (`--bg-2` with a 4–10% accent wash and a hairline border), so the same file reads correctly in light and dark mode without needing a separate dark asset.

## Motion

Handled by `resources/js/site.js` (GSAP + ScrollTrigger):

- hero stagger and clip-path reveal,
- section reveals and grouped stagger,
- image parallax inside media frames,
- counters for the indicator band,
- magnetic primary buttons,
- research hover preview,
- native `<dialog>` gallery lightbox,
- View Transitions between pages.

All of it is skipped when `prefers-reduced-motion: reduce`, and `.motion` is only added when JavaScript runs.

## Accessibility

- Skip link, `aria-current`, visible `focus-visible` rings, dialog semantics, keyboard-operable `<details>` dropdowns.
- Dark surfaces use `--accent-on-dark` for links so contrast holds on charcoal.
- Images carry intrinsic `width`/`height`; decorative marks are `alt=""`.
