# Interaction Inventory

The reference is served **without JavaScript**. No `<script>` tags exist on any page. `site.css` hides JS-dependent controls. All interactions below are CSS or native HTML.

## Global

| Interaction | Behaviour | Implementation |
|---|---|---|
| Floating navigation | Glass panel with sheen on hover/focus | `:hover`, `:focus-within`, backdrop-filter |
| Active nav item | Surface pill and full-opacity text | `.is-active` |
| Activities dropdown | Opens on hover and keyboard focus | `.nav-dropdown:hover/:focus-within > .nav-dropdown-panel` |
| Mobile navigation | Full-screen panel opened by URL fragment | `#mobile-navigation:target`, close link |
| Theme | Follows operating system preference | `prefers-color-scheme` |
| Manual theme toggle | Present but hidden | `.theme-toggle { display:none }` |
| Reduced motion | Transitions removed/limited | `prefers-reduced-motion` |
| Skip link | Visible on keyboard focus | `:focus` translate |

## Buttons and links

- Primary/ghost buttons translate up 1px on hover; active state scales 0.98.
- Link arrows translate `(2px, -2px)` and underline appears on hover.
- Nav links gain a surface background and brighter text.
- Profile links gain a subtle surface background; arrow fades in.

## Cards and imagery

- Portrait images scale 1.025 on hover over 0.9s.
- Research/gallery images scale 1.035 on hover over 0.6–0.65s.
- Gallery tiles are static figures; lightbox is disabled.
- No carousels, no scroll effects, no parallax.

## Content widgets

| Widget | Reference behaviour | Static limitation |
|---|---|---|
| Research project search | Input present | Toolbar hidden (`.explorer-toolbar { display:none }`) |
| Research area filter | Select present | Hidden |
| Publication search/sort | Inputs present | `.pub-toolbar { display:none }` |
| Gallery category filter | Buttons present | `.gallery-toolbar > div:first-child { display:none }` |
| Copy e-mail | Button present | `.copy-email { display:none }` |
| Teaching course accordion | Native `<details>/<summary>` | Fully functional without JS |
| Contact form | None | Email links only |

## Redesign note

The reference is still a no-JavaScript static site. The current reconstruction keeps all public content usable without JavaScript, but adds a progressive GSAP/ScrollTrigger motion layer (bundled by Vite) for the redesigned experience. Motion is disabled under `prefers-reduced-motion`; navigation, `<details>` accordions, and the mobile `:target` menu remain native.

## Reconstruction policy

- Public pages keep the no-JS experience. No Alpine or custom JavaScript is added for public interactions.
- Admin panel uses Livewire and Flux, which already provide the required client-side behaviour.
- Native `<details>` is reused for course accordions.
