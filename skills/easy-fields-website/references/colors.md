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

With PHP on the machine, from the folder of this skill:

```
php scripts/colors.php '#12343b' '#d9ae62' dark
```

First the ground, then the accent, then `dark` or `light`. It prints the palette for `settings.color.palette` in `theme.json` with the slugs of Twenty Twenty-Five, then the contrast of every pair of text and background. An accent that cannot be read is made lighter or darker and keeps its hue. Exit code 0 means every pair reaches 4.5:1. The script writes no file and opens no connection.

Without PHP, choose the eight tones by the same rules and check each pair with a contrast tool: text, quiet text and accent on the background and on the section background, and the background color as text on the accent.

Then look at the page, not only at the numbers: opening, a section with a background, a button, a photo beside text.
