/** Text for each pattern. The code itself lives in src/patterns/<id>/. */
export const CATEGORIES = ['Layout', 'Marketing', 'Content'] as const;
export type Pattern = {
  id: string;
  name: string;
  category: (typeof CATEGORIES)[number];
  summary: string;
  a11y: string[];
  diff: string[];
};

export const PATTERNS: Pattern[] = [
  { id: 'hero-split', name: 'Hero Split', category: 'Layout', summary: 'Headline and buttons beside a photo.',
    a11y: ['Both actions are links with a thick focus ring.', 'Uses an h2. Change it to h1 if this is the top of the page.', 'The photo needs real alt text. Use empty alt if it is only decoration.'],
    diff: ['Blade pulls the photo from the media library with srcset and sizes. The block starts with a placeholder URL.', 'Blocks take colors and button shapes from your theme, not from these Tailwind classes.', 'Blade names the section with aria-labelledby. The block version does not.'] },
  { id: 'pricing-table', name: 'Pricing Table', category: 'Marketing', summary: 'Three plans side by side.',
    a11y: ['Plans are a list, so screen readers can announce how many there are.', 'Each button names its plan, so no two links sound the same.', 'Headings step from h2 to h3.'],
    diff: ['Blade loops over your data. Blocks are typed by hand for each plan.', 'The block version uses columns, which are not announced as a list.', 'Blade keeps buttons lined up at the bottom. Blocks need extra CSS for that.'] },
  { id: 'faq-accordion', name: 'FAQ Accordion', category: 'Content', summary: 'Questions that open and close.',
    a11y: ['Built on details and summary, so it works by keyboard with no script.', 'Summary shows a focus ring.', 'Answers stay in the page for search and find-in-page.'],
    diff: ['The block version uses the core Details block, added in WordPress 6.3.', 'Blade can read questions from a custom field or post type.', 'Neither version adds FAQ schema.'] },
  { id: 'comparison-grid', name: 'Comparison Grid', category: 'Layout', summary: 'Two options, point by point.',
    a11y: ['Each option has its own h3, so people can jump between them.', 'Points are real lists.', 'Meaning never depends on color.'],
    diff: ['Blade takes any number of options from data.', 'Columns are fixed in the editor until someone adds one.', 'Card borders come from Tailwind. In blocks, set them in the editor or theme.json.'] },
  { id: 'testimonial-strip', name: 'Testimonial Strip', category: 'Marketing', summary: 'Three quotes in a row. Placeholder text only.',
    a11y: ['Quotes use blockquote with the name beside them.', 'No auto-rotating slider, so nothing moves while someone reads.', 'Use only real quotes you have permission to share.'],
    diff: ['Blade prints nothing when there are no quotes. Blocks keep showing placeholders until you edit them.', 'Blade uses figure and figcaption. The Quote block uses cite.', 'Never publish the placeholder text.'] },
  { id: 'cta-banner', name: 'CTA Banner', category: 'Marketing', summary: 'One clear next step on a dark band.',
    a11y: ['Light text on a dark background.', 'The focus ring turns white so it shows on the dark band.', 'One action only.'],
    diff: ['Blocks use the theme colors named "contrast" and "base". If your theme has no such colors, pick them in the editor and check contrast.', 'Blade colors are fixed by the Tailwind classes.', 'Full width in blocks needs a theme that supports wide and full alignment.'] },
  { id: 'author-bio-card', name: 'Author Bio Card', category: 'Content', summary: 'Who wrote this and why to trust them.',
    a11y: ['Marked as an aside, since it supports the main content.', 'The link text includes the author name.', 'The portrait has alt text with the name.'],
    diff: ['Blade reads name, bio and avatar from the WordPress user, so it updates by itself.', 'The block version is typed in once and does not follow the post author.', 'Blade prints nothing when the author has no bio.'] },
  { id: 'feature-matrix', name: 'Feature Matrix', category: 'Layout', summary: 'A table of what each plan includes.',
    a11y: ['Column and row headers have scope set.', 'Yes and No are words, not icons or color.', 'The wrapper scrolls by keyboard on small screens.'],
    diff: ['The Table block saves the row headers, but check them if you edit the table by hand.', 'Blade builds rows from data and translates Yes and No.', 'The block version has no keyboard-focusable scroll wrapper.'] },
];

export const notesText = (p: Pattern) =>
  `${p.name}: Blade vs. blocks\n\n${p.diff.map((d) => `- ${d}`).join('\n')}\n\nAccessibility\n${p.a11y.map((d) => `- ${d}`).join('\n')}\n`;
