# PainelWP

## Project Overview

WordPress block theme (FSE) for PainelWP — hub de curadoria sobre o ecossistema WordPress no Brasil.
Dark Bento Grid design with deep purple tones. Language: pt-BR.

## Theme Path

`/painelwp/` — all theme files live here.

## Local Development

### WordPress Playground (preferred)

```bash
cd painelwp
npx @wp-playground/cli@latest server --auto-mount --port=9400 --blueprint=../blueprint.json
```

- Opens at http://localhost:9400
- Auto-detects and activates the theme
- Ephemeral SQLite-backed instance — no production data
- Requires Node.js >= 20.18
- Add `--wp=<version>` or `--php=<version>` to test compatibility
- Add `--login` to start a logged WordPress instance

### Useful Playground Flags

- `--xdebug` — enable Xdebug for PHP debugging
- `--verbosity=debug` — verbose output for troubleshooting
- `--port=<number>` — use alternative port if 9400 is busy

## Design Tokens

| Token            | Value                    | Slug             |
|------------------|--------------------------|------------------|
| Primary          | `#2D126B`                | roxo-painel      |
| Background       | `#0A0516`                | deep-midnight    |
| Hover            | `#3D1B95`                | roxo-destaque    |
| Foreground       | `#FFFFFF`                | branco           |
| Border           | `rgba(255,255,255,0.1)`  | borda-sutil      |
| Decorative       | `rgba(255,255,255,0.2)`  | decorativo       |

## Architecture

- **theme.json v3** — requires WP 6.6+
- **Font**: Plus Jakarta Sans (variable WOFF2, weights 400-700)
- **Bento grids**: custom CSS classes (`.bento-grid`, `.bento-grid-hero`, `.bento-grid-3col`) — WP Group block can't do asymmetric spanning
- **CSS specificity**: uses `:root :where()` so Global Styles always win
- **Patterns**: PHP files in `/patterns/` — auto-discovered, no manual registration
- **Style variations**: JSON files in `/styles/` (e.g., `light.json` for light mode)

## File Structure

```
painelwp/
├── theme.json              # Global settings and styles
├── style.css               # Bento grid system + utility CSS
├── functions.php            # Pattern categories registration
├── assets/fonts/            # Plus Jakarta Sans variable WOFF2
├── templates/               # index, home, single, page, archive, 404
├── parts/                   # header, footer
├── patterns/                # 9 patterns (hero, sections, cards, cta)
└── styles/                  # Style variations (light.json)
```

## Pattern Categories

Registered in `functions.php`:
- `painelwp-hero` — Hero sections
- `painelwp-sections` — Content sections
- `painelwp-cards` — Card layouts
- `painelwp-cta` — Call to action blocks

## Style Variations

- **Default (Dark)**: Deep midnight background with white text
- **Light**: Soft lavender background (`#F8F6FC`) with dark purple text (`#1A0A3E`)

Style variations override the palette via `/styles/*.json`. Cards (`.card-painel`) always keep white text on purple/dark backgrounds regardless of variation.

## Conventions

- All user-facing text in Brazilian Portuguese (pt-BR)
- Border radius: 28px for cards, 24px for buttons
- Content width: 720px, Wide: 1280px, Breakpoint: 782px
- Never hardcode colors — use theme.json preset variables
- New patterns go in `/patterns/` as PHP files with proper header comments
- New style variations go in `/styles/` as JSON files with `title` property
