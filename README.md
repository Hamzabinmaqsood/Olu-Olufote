# Olu Olufote — personal site

Single-page static site. No build step, no dependencies, no third-party requests.

```
index.html                 everything: markup, styles, script
images/olu-hero.jpg        hero portrait (4:5)
images/olu-book.jpg        holding The Wealth Pyramid, Framework section (4:5)
images/olu-portrait.jpg    Perspective section (square)
images/olu-avatar.jpg      Contact sign-off (square, crops to a circle)
fonts/                     Fraunces + Hanken Grotesk, self-hosted woff2
robots.txt                 crawler rules + sitemap pointer
sitemap.xml                single-page sitemap
CNAME                      custom domain for GitHub Pages
```

## Hosting: GoDaddy

Deploy the contents of this folder to the document root that serves olufote.com.
It is a static site plus one PHP file, so nothing needs installing.

Upload everything EXCEPT:

```
README.md            notes, not for the server
.github/             CI config
CNAME                GitHub Pages only
sitemap.xml          upload this one — just don't forget it
```

### The contact form

`contact.php` handles it. Open it and confirm the two values at the top:

- `$TO` — where enquiries land
- `$FROM` — must be an address **on olufote.com** (create it in GoDaddy email
  first). Mail sent "from" a domain the server does not own is usually binned
  as spoofed, and that is the single most common reason these forms appear to
  work but nothing arrives.

It validates server-side as well as in the browser, blocks header injection,
has a honeypot, and throttles to 5 messages per IP per hour.

**Test it properly after deploying:** submit a real message and confirm it
arrives, including in the spam folder. If delivery is unreliable, switch from
PHP `mail()` to authenticated SMTP using the mailbox GoDaddy provides — that
fixes deliverability in almost every case.

If the site ever moves to a host without PHP, change `FORM_ENDPOINT` near the
bottom of `index.html` to a Formspree or Web3Forms URL and delete `contact.php`.

## Domain

Live domain is **olufote.com**, registered in Olu's GoDaddy account. It is already
set throughout: canonical, og:url, absolute og:image and twitter:image, JSON-LD
urls, robots.txt and sitemap.xml.

DNS at GoDaddy (olufote.com only — leave the wealthpyramid domains alone):

```
A     @    185.199.108.153
A     @    185.199.109.153
A     @    185.199.110.153
A     @    185.199.111.153
AAAA  @    2606:50c0:8000::153
AAAA  @    2606:50c0:8001::153
AAAA  @    2606:50c0:8002::153
AAAA  @    2606:50c0:8003::153
CNAME www  hamzabinmaqsood.github.io
```

Repo → Settings → Pages → Custom domain → `olufote.com`. Tick Enforce HTTPS once
it appears (can take up to 24 hours after DNS resolves).

The `CNAME` file in the repo root holds the domain too. Keep it: this site deploys
through a GitHub Actions workflow, and that file is what reliably carries the
custom domain into each deploy.

After DNS propagates, submit the sitemap in Google Search Console. That is also
what gives you query data to work with in Keyword Planner later.

## What is already done for SEO

- One `<h1>`, clean `h2`/`h3` outline, ~1,000 words of real indexable copy
- Title 66 characters, meta description 155 — both inside the usual truncation limits
- `lang="en-GB"`, `og:locale`, `robots` with `max-image-preview:large`
- JSON-LD `@graph`: WebSite, ProfilePage, Person, Organization (with the FCA
  firm reference) and Book. Validate at search.google.com/test/rich-results
  after the domain is live
- `rel="me"` on the social links, which ties the profiles to the person entity
- Descriptive alt text on every image; no empty links
- The nine levels are real markup, not JavaScript, so they are crawlable
- Self-hosted fonts, no third-party requests, lazy-loaded below-fold images and
  explicit width/height — all of which help Core Web Vitals

What is NOT done, deliberately: no keyword stuffing, no hidden text, no invented
FAQ schema. Those cost more than they return.

## Local preview

```
python -m http.server 8000
```

## Deploying on GitHub Pages

Settings → Pages → Deploy from a branch → `main` → `/ (root)`.

## The pyramid

Colours and icons follow the printed cover of The Wealth Pyramid. Both live in
the script:

```js
var BRAND = {1:"#0B4FAE", ... 9:"#F0A557"};   // base blue up to apex orange
var ICONS = { target, mind, gem, flow, piggy, chart, shield, bird, tree };
```

The hex values were sampled from a photograph of the cover and white-balanced,
so they are very close but not guaranteed identical to the source artwork. If
the designer can supply the brand hex values or the original SVG, drop them
into `BRAND` / `ICONS` and everything updates at once — the pyramid, the level
list icons and the detail panel all read from there.

## Editing the nine levels

They live in the markup, in `<ul class="levels">` inside the Framework section.
Each `<button>` carries its own content:

- `data-icon` — which icon from the `ICONS` map
- `data-tier` — which of the three bands it belongs to
- `data-copy` — the longer description shown in the detail panel
- `<b>` the level name, `<em>` the one-line summary

The script reads all of this from the DOM at load, so one edit updates the
pyramid, the list and the Find Your Level result together. Nothing is
duplicated in JavaScript. Level descriptions currently match wealthpyramid.co.uk.

## Editing colours

Two blocks at the top of the `<style>`: `:root` for light, `html[data-theme="dark"]`
for dark. Every site colour is a variable (the pyramid is separate — see above).
If you change them, re-check contrast; the current values all pass WCAG AA.

## Swapping photos

Replace the files in `images/` keeping the same names. Hero and book want 4:5,
the other two square.

## Quiz questions

`QUESTIONS` in the script. Each entry maps to the level number a "not yet"
answer should land on; `RESULT` holds the matching response copy.
