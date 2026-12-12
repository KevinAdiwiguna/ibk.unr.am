# Design System — Public Redesign

This document describes the current public design system. The original reference audit remains in `website-audit.md`; this redesign intentionally moves beyond the source visual language.

## Direction

**Modern interactive editorial portfolio.** Dark cinematic heroes, warm paper content fields, oversized serif display type, technical mono labels, asymmetric compositions, and purposeful motion. Content and information architecture from the reference are preserved.

## Colour

### Light (paper)

| Token | Value |
|---|---|
| `--bg` | `#f1ece1` |
| `--bg-2` | `#e5dccc` |
| `--bg-3` | `#d8cfbd` |
| `--fg` | `#10120f` |
| `--fg-soft` | `#4d5048` |
| `--muted` | `#706c62` |
| `--line` | `rgba(16,18,15,.13)` |
| `--accent` | `#b65c2c` |
| `--accent-2` | `#df9865` |
| `--jade` | `#4f7469` |

### Night (heroes, CTA, footer, selected sections)

| Token | Value |
|---|---|
| `--night` | `#070907` |
| `--night-2` | `#0e110d` |
| `--paper` | `#f4efe5` |
| `--paper-soft` | `#cdc6b8` |

Dark-mode tokens are available for accessibility/theme preference; night sections remain fixed dark for a consistent cinematic identity.

## Typography

- **Display:** Instrument Serif 400, normal and italic. Used for hero, section titles, project titles, years, stats, footer name.
- **Body/UI:** Inter 100–900.
- **Metadata:** system monospace, uppercase, 0.56–0.7rem, letter-spacing 0.08–0.14em.
- Hero: `clamp(3.2rem, 7.8vw, 8.2rem)` / 1.06 line-height / -0.055em.
- Page hero: `clamp(3rem, 7.4vw, 8rem)` / 1.02 / -0.05em.
- Section title: `clamp(2.6rem, 5.5vw, 6rem)` / 1.0 / -0.045em.
- Body: 0.92–1.05rem / 1.6–1.8.
- `text-wrap: balance` on headings, `pretty` on paragraphs, tabular numerals for years/stats.

## Layout

- Container: max 1480px, gutter `clamp(1.25rem, 4vw, 4.5rem)`.
- 12-column grids for heroes, projects, and splits.
- Section rhythm: `clamp(5rem, 9vw, 9rem)`.
- Asymmetry: 1.2/0.8 hero split, 5/7 about split, alternating 6/6 project compositions.
- Sections alternate paper, paper-2, night, and night-2 surfaces.
- Sharp corners: 2px buttons, 1px borders, no generic rounded cards.

## Components

- Header: transparent over dark heroes; becomes glass-paper on scroll via JS; mono uppercase nav with underline indicator.
- Mobile menu: full-screen night overlay via `:target`; oversized serif links with numeric indexes.
- Hero: staggered line reveal, layered portrait collage, orbital background ring, editorial meta rail, scroll cue.
- Research index: numbered editorial rows with hover image preview on fine pointers.
- Projects: alternating large image/text compositions with clip-path reveals and parallax.
- Stats: oversized display numerals with animated counters.
- About: sticky portrait frame, prose, oversized quote.
- Timeline: large accent years, editorial rows.
- Publications: year/title/metadata rows with hover accent.
- Teaching: oversized group headings + native `<details>` course accordions.
- Activities: full-bleed split panels with photographic overlays.
- Gallery: 12-column editorial mosaic with varied spans and native `<dialog>` lightbox.
- CTA/footer: night surfaces, huge serif type, email link, footer grid.

## Motion

- GSAP + ScrollTrigger, bundled through Vite. Public only; admin does not load the motion bundle.
- Hero: staggered line reveal, clip-path image reveal, floating image scale.
- Scroll: `data-reveal` and `data-reveal-group` entrances (once only).
- Parallax: `data-parallax` images on desktop only (≥900px), scrub-based.
- Counters: `data-count` with ScrollTrigger.
- Magnetic: `data-magnetic` buttons on fine pointers.
- Research preview: cursor-following image preview on fine pointers.
- Page transitions: CSS View Transitions API with root fade fallback.
- All motion disabled under `prefers-reduced-motion`; no scroll hijacking, no scroll locking, `scroll-behavior: smooth` falls back to auto.
- No-JS: content is visible, navigation works, `<details>` accordions work.

## Accessibility

- Skip link, semantic landmarks, one `h1` per page.
- `aria-current` on active navigation.
- Visible `:focus-visible` rings.
- Image dimensions on all images, meaningful alt text, decorative icons `aria-hidden`.
- Native `<details>` navigation and course accordions.
- `theme-color`, `color-scheme`, readable contrast, reduced-motion support.
- Admin dialogs use `role="dialog"`, `aria-modal`, labelled headings, Escape-to-close, sticky table headers, and loading states.
