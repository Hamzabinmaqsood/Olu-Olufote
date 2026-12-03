# Olu Olufote — personal site

Single-page static site. No build step, no dependencies, no third-party requests.

```
index.html                 everything: markup, styles, script
images/olu-hero.jpg        hero portrait (4:5)
images/olu-portrait.jpg    square portrait, Perspective section
images/olu-avatar.jpg      round avatar, Contact sign-off
fonts/                     Fraunces + Hanken Grotesk, self-hosted woff2
```

## Local preview

Open `index.html` directly, or for a closer match to production:

```
python -m http.server 8000
```

## Deploying on GitHub Pages

Settings → Pages → Deploy from a branch → `main` → `/ (root)`.

## Before the domain goes live

In `<head>`, set `<link rel="canonical">` and `<meta property="og:url">` to the real
URL, and make `og:image` / `twitter:image` absolute (`https://domain/images/olu-hero.jpg`).
Facebook, LinkedIn and X will not resolve relative image paths when generating a
link preview.

## Editing the nine levels

They live in the markup, in `<ul class="levels">` inside the Framework section.
Each `<button>` carries its own copy:

- `data-tier` — which of the three tiers it belongs to
- `data-copy` — the longer description shown in the detail panel
- `<b>` — the level name
- `<em>` — the one-line summary in the list

The script reads all of this from the DOM at load, so the pyramid, the detail
panel and the Find Your Level result all update from that one edit. Nothing is
duplicated in JavaScript.

## Editing colours

Two blocks at the top of the `<style>`: `:root` for light, `html[data-theme="dark"]`
for dark. Every colour on the page is a variable. If you change them, re-check
contrast — the current values all pass WCAG AA.

## Swapping the photos

Replace the files in `images/` keeping the same names. Hero wants 4:5, the other
two square. If a transparent-background PNG becomes available, change the
extension in `index.html` and set `.hero-figure img{background:none;border:0}`.

## Quiz questions

`QUESTIONS` in the script. Each entry maps to the level number a "not yet" answer
should land on; `RESULT` holds the matching response copy.
