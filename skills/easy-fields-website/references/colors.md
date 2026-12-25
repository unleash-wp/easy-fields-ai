# Colors

Two colors are enough: a **ground** that tints backgrounds and texts, and one **accent** for links and buttons. Everything else is worked out from them.

## Where the two colors come from

Take the first of these that exists:

1. Colors the user names, or the logo.
2. A website the user shows as an example. Use its colors, and name them in the plan. If you want to leave them, say so and wait for the yes.
3. The main photo: the ground from its dark or quiet areas, the accent from the one thing in it that glows.
4. The business, its material and its light: linen and brass, slate and moss, plaster and ink. Say in one sentence why the colors fit. If the sentence would fit any other business as well, choose again.

Without a color from the user, show two different directions in the plan, each with ground, accent and the reason, and let the user pick. Build only after that.

## What makes them fit together

- **One accent.** It marks what can be clicked and nothing else. A second bright color on a large area competes with it.
- **The ground is quiet, the accent is clear.** Two strong colors side by side, such as bright blue and orange, look loud on a whole page.
- **Neutral tones carry the tint of the ground.** Pure gray and pure black look like a foreign part beside a colored background.
- **Photos belong to the palette.** A picture whose main color works against it is replaced, or kept small.
- **Not the first idea.** Cream with terracotta, black with neon green and a gradient from purple to blue are on very many generated pages. Use them only if the user asks for them.

## Work out the palette

Work in OKLCH, where equal steps of lightness look equal in every hue. Read lightness, chroma and hue of the ground and the accent, then make eight tones with the slugs of Twenty Twenty-Five. "Ground, up to 0.045" means: the hue of the ground, with its own chroma but never more than 0.045. `accent-2` and `accent-3` take hue and chroma from the finished `accent-1`.

| Slug | For | Dark: lightness | Dark: color | Light: lightness | Light: color |
|---|---|---|---|---|---|
| `base` | Background | 0.21 | ground, up to 0.045 | 0.985 | ground, up to 0.006 |
| `contrast` | Text | 0.95 | ground, up to 0.012 | 0.24 | ground, up to 0.035 |
| `accent-1` | Accent | its own, see below | accent | its own, see below | accent |
| `accent-2` | Accent, pointed at | `accent-1` + 0.06 | `accent-1` | `accent-1` - 0.06 | `accent-1` |
| `accent-3` | Quiet accent | 0.36 | `accent-1`, up to 0.05 | 0.91 | `accent-1`, up to 0.05 |
| `accent-4` | Quiet text | 0.77 | ground, up to 0.025 | 0.45 | ground, up to 0.03 |
| `accent-5` | Section background | 0.27 | ground, up to 0.05 | 0.95 | ground, up to 0.014 |
| `accent-6` | Lines | 0.38 | ground, up to 0.04 | 0.86 | ground, up to 0.02 |

- **The accent has to be readable.** Keep its hue and move only its lightness, in steps of 0.01, up on dark and down on light, until it reaches 4.6:1 on `base` and on `accent-5`.
- **A tone the screen cannot show** loses chroma, not lightness.
- **Write hex values** into `settings.color.palette` in `theme.json`.

Two finished examples from the ground `#12343b` and the accent `#d9ae62`:

| Slug | Dark | Light |
|---|---|---|
| `base` | `#001d23` | `#f6fbfc` |
| `contrast` | `#e6f1f3` | `#072429` |
| `accent-1` | `#d9ae62` | `#8a6204` |
| `accent-2` | `#edc175` | `#755202` |
| `accent-3` | `#4b3a1d` | `#f3debd` |
| `accent-4` | `#a3b9be` | `#425a5f` |
| `accent-5` | `#082c32` | `#e5f1f4` |
| `accent-6` | `#28484f` | `#c3d5d9` |

## Check the contrast

Calculate it from the hex values, never estimate it. For each of red, green and blue take c = value / 255, then c / 12.92 up to 0.04045 and ((c + 0.055) / 1.055)^2.4 above. The light of a color is 0.2126 red + 0.7152 green + 0.0722 blue, and the contrast is (lighter + 0.05) / (darker + 0.05). If you can run code, let the computer do it. If not, let the user check the pairs with a contrast tool, and say that you have not calculated them.

Every pair needs 4.5:1 or more:

- `contrast` on `base`, `accent-5` and `accent-3`
- `accent-4` on `base` and `accent-5`
- `accent-1` on `base` and `accent-5`
- `base` as text on `accent-1` and on `accent-2`

Then look at the page, not only at the numbers: opening, a section with a background, a button, a photo beside text.
