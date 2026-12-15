# CAMT presentation

Web slides for Tibor Sekelj’s CMU CAMT guest seminar **Agentic Engineering: Specs, verification, and coding agents** (Thursday 17 December 2026).

The look follows [tibor.io](https://tibor.io) (type, color, spacing, light and dark). Slide wording is transferred from `docs/source-deck.md`; the original Google Slides visual style is not.

## Run locally

PHP 8.3+, Composer, and Node 22.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

On this Mac with Laravel Herd, the app is served at [https://camt-presentation.test](https://camt-presentation.test) after `herd link` and `herd secure` in this directory.

Audience slides: `/` or `/slides/1` … `/slides/39`.  
Presenter view: `/presenter/26` (notes plus the next slide).

## Keyboard

| Key | Action |
| --- | --- |
| Right, Down, Space, Page Down | Next slide |
| Left, Up, Backspace, Page Up | Previous slide |
| Home / End | First / last slide |
| P | Toggle presenter and audience views |
| F | Fullscreen |

Slide number is in the URL. The thin bar at the top is progress. Appendix slides (skipped in the original slideshow) stay in the deck at the end and are labelled Appendix. Speaker notes never appear on the audience view.

## Tests

```bash
vendor/bin/pint --test
php artisan test
```
