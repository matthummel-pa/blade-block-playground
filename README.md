# Blade-to-Block Parity Playground

- **Project ID:** `free-03`
- **Thesis:** Show the same pattern as Sage Blade, core block markup and Tailwind HTML, and what differs.
- **Stack:** Astro (static), Tailwind CSS v4
- **Status:** [~] Built, awaiting review

## Run it

```bash
npm install
npm run dev
npm test           # pattern files, block comments, Blade escaping
npm run typecheck
npm run build      # static files in dist/
```

Deploy to Netlify from the repo root. For a sub-folder:
`BASE_PATH=/labs/blade-block/ npm run build`.

## Add or edit a pattern

Code is in `src/patterns/<id>/`. Names and notes are in `src/data/patterns.ts`.
After editing `blocks.html`, paste it into a real block editor and check for errors.

## What was checked

- Block markup was generated with `@wordpress/block-library` 12.4.1 and parsed with no invalid blocks.
- Every Blade file renders with Laravel's Blade engine, using stand-in WordPress functions.

## Known limits

- Block markup for all 8 patterns opened in the WordPress 7.2 editor (default block theme) with no invalid or fallback blocks.
- Not yet tried in a real Sage 11 theme.
- Older WordPress versions may ask to "recover" a block.
- The preview shows the Tailwind version only.
- `npm audit` flags build-time packages under Astro. The built site does not ship them.

## Design

The page uses `src/styles/tokens.css` (copied from the brand tokens). The snippets use stock
Tailwind colors so they drop into any theme.
