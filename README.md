![Blade-to-Block Parity Playground: One section written three ways: Sage Blade, core blocks and Tailwind HTML.](docs/img/banner.png)

# Blade-to-Block Parity Playground

One section written three ways: Sage Blade, core blocks and Tailwind HTML.

**[Try it live](https://blade-block-playground.netlify.app/)** · **[Help and support](https://matthummel-pa.github.io/blade-block-playground/)** · **[Release notes](https://github.com/matthummel-pa/blade-block-playground/releases)**

![License: MIT](https://img.shields.io/badge/license-MIT-1d5fd6) ![Version 1.0.0](https://img.shields.io/badge/version-1.0.0-15803d) ![Free](https://img.shields.io/badge/price-free-0f2a52)

**Who it is for:** WordPress and Sage developers choosing between a Blade template and core blocks.

## How it works

![Four steps: Pick a section, Compare three versions, Read what differs, Copy the code you need](docs/img/how-it-works.png)

## What you get

| Feature | What it does |
|---|---|
| **8 patterns** | Hero Split, Pricing Table, FAQ Accordion, Comparison Grid, Testimonial Strip, CTA Banner, Author Bio Card, Feature Matrix. |
| **Three formats** | Sage Blade, core block markup, Tailwind HTML. |
| **Trade-off notes** | What you give up with each choice. |
| **Accessibility notes** | Specific to each pattern. |
| **Filters** | Layout, Marketing and Content. |

## Screenshots

![The Pricing Table pattern page with its live preview. Placeholder prices.](docs/img/result.png)

*The Pricing Table pattern page with its live preview. Placeholder prices.*

<details>
<summary><strong>Start screen, desktop and phone</strong></summary>
<br>
<img src="docs/img/home.png" width="600" alt="Blade-to-Block Parity Playground start screen on a desktop">
<img src="docs/img/mobile.png" width="200" alt="Blade-to-Block Parity Playground start screen on a phone">
</details>

## Run it

Node 22.18 or newer. No backend, no secrets.

```bash
npm install
npm run dev
npm test           # pattern files, block comments, Blade escaping
npm run typecheck
npm run build      # static files in dist/
```

## Add or edit a pattern

- Code lives in `src/patterns/<id>/` as `blocks.html`, `sage.blade.php` and `tailwind.html`.
- Names and notes live in `src/data/patterns.ts`.
- After editing `blocks.html`, paste it into a real block editor and check for errors.

## What was checked

- Block markup was generated with `@wordpress/block-library` 12.4.1 and parsed with no invalid blocks.
- All 8 patterns opened in the WordPress 7.2 editor (default block theme) with no invalid or fallback blocks.
- Every Blade file renders with Laravel's Blade engine, using stand-in WordPress functions.

## Deploy

Deploy to Netlify from the repo root. For a sub-folder: `BASE_PATH=/labs/blade-block/ npm run build`.

## Known limits

- Not yet tried in a real Sage 11 theme.
- Older WordPress versions may ask to “recover” a block.
- The preview shows the Tailwind version only.
- npm audit flags build-time packages under Astro. The built site does not ship them.

## Help and feedback

- [Support page](https://matthummel-pa.github.io/blade-block-playground/) has steps and common questions.
- [Open an issue](https://github.com/matthummel-pa/blade-block-playground/issues/new) for a bug or an idea.

## Built with

Astro, Tailwind CSS v4. Colors and type live in one `tokens.css` file.

## License

[MIT](LICENSE). Made by [Matt Hummel](https://matthummel.com/). More free tools at [labs.matthummel.com](https://labs.matthummel.com/).
