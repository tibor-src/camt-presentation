# CAMT presentation

Web slides for Tibor Sekelj’s CMU CAMT guest seminar **Agentic Engineering: Specs, verification, and coding agents** (Thursday 17 December 2026).

The look follows [tibor.io](https://tibor.io) (type, color, spacing, light and dark). Slide wording is transferred from `docs/source-deck.md`; the original Google Slides visual style is not.

## Run locally

PHP 8.5, Composer, and Node 22.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

On this Mac with Laravel Herd, the app is at [https://camt-presentation.test/slides/1](https://camt-presentation.test/slides/1) after `herd link` and `herd secure` in this directory.

Audience slides: `/`, `/slides`, or `/slides/1` … `/slides/40`.  
Presenter view (local / direct URL): `/presenter/1` (notes plus the next slide). Thank You is slide 40; End jumps there. There is no extra End card. There is no presenter/audience switch in the public chrome. The Space Invaders FRD is `prompts/SPEC.md`, not a slide.

For a talk, open presenter on the laptop (`/presenter/1`) and audience on the projector (`/` or `/slides`). The two windows stay in lockstep on this machine even across browsers (Cursor’s browser and Chrome): each next posts the current slide to `/sync`, and the other window polls that same-origin cursor. Presenter is the control surface; a newly opened audience window jumps to the presenter’s current slide.

## Keyboard

| Key | Action |
| --- | --- |
| Right, Down, Space, Page Down | Next slide |
| Left, Up, Backspace, Page Up | Previous slide |
| Home / End | First / last slide (chrome Home / End links too) |
| O or Escape | Toggle slide overview |
| F | Fullscreen |

O or Escape opens a grid of every slide. Click a tile to jump; that jump posts to `/sync` so the audience window follows. Slide number is in the URL. The thin bar at the top is progress. Speaker notes never appear on the audience view.

## PDF

Audience slides only, landscape 16:9, no speaker notes. Requires Google Chrome or Chromium.

```bash
php artisan slides:pdf
```

Writes `storage/app/camt-presentation.pdf`. Optional path:

```bash
php artisan slides:pdf ~/Desktop/camt-presentation.pdf
```

## Tests

```bash
vendor/bin/pint --test
php artisan test
```
