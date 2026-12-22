# Design rules

Read this before you plan a page, and again before you write `theme.json`, CSS or a block. The look itself, such as colors, fonts and mood, comes from the user and the business.

## Every page

- **Facts come from the user.** Opening hours, address, tax, what a price includes, benefits, numbers and reviews stand on the page only if the user gave them. For each missing fact leave the line out and put it on the list of open points. No sample address, no "including VAT" by guess, no "opens soon".
- **Every button leads somewhere real.** No phone number yet: no "Call us" button, also not a gray one, and the number goes to the top of the open points.
- **Prices come early.** On a page that sells, the order is: opening, one short section that says what it is, then the prices. Everything else follows.
- **Each section has the form its content needs.** A few services: a list with a sentence each, or picture and text side by side. Steps: a heading and a sentence each, one below the other. Facts: a short list, or a table where you can write one. A row of equal boxes stands on a page once at most, for things the visitor compares, such as prices.
- **A section starts with its heading.** Nothing small stands above it.
- **Steps are named, not numbered.** The heading of a step says what happens: "We measure at your home".
- **Sentences use commas, colons and full stops, never a dash.** The title of a WordPress page is only its name, such as "Services". Only where you write the title of the browser tab yourself, a `|` stands between page and site name.
- **No item stands alone in the last row.** Four things stand in two or four columns, three in three, five in a list.

## Theme, CSS and own blocks

Only when you can write files of the theme or a block. On a page built from drafts alone the theme decides these things: tell the user what does not fit.

- **Every color, font, size and space is a preset in `theme.json`.** CSS uses only `var(--wp--preset--...)`, also for white, borders, shadows and gradients. Other lengths are in `rem`. `px` is only for lines of 1px.
- **Sections have the same space above and below,** also next to a section with a background. A heading stands closer to its own text than to whatever comes before it.
- **Boxes, steps and list items are set apart by space, by a background, or by a line of 1px.** A thicker line on one side only, such as a colored bar on top or on the left, is not used anywhere.
- **No single word in the last line:** `text-wrap: balance` for headings, `text-wrap: pretty` for `p` and `li`. In a heading, a word with a hyphen stays on one line: `<span style="white-space:nowrap">`, or a wording without it.
- **It fits a screen of 320px** without scrolling sideways: one column on a phone, more columns from a `min-width` on, `overflow-wrap: break-word` for long words. A box with `aspect-ratio` gets no `min-height`: together they can push it past the edge. ([WCAG 1.4.10](https://www.w3.org/WAI/WCAG22/Understanding/reflow.html))
- **The whole menu can be reached on a phone.** The Navigation block of WordPress does this. Do not hide a menu without a replacement.
- **Links that stand alone are at least 1.5rem high and wide**, with padding if needed. ([WCAG 2.5.8](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html))
- **Movement only for people who want it:** smooth scrolling, transitions and animations go inside `@media (prefers-reduced-motion: no-preference)`. ([web.dev](https://web.dev/articles/prefers-reduced-motion))
