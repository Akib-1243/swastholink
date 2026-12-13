# Motion in the UI package

Use motion to answer a question about a state change. A switch shows where its thumb went. A sheet shows which edge it came from. A changing progress bar shows how far the task has advanced. Keep labels, focus, and the final state understandable with all animation disabled.

## Timing and easing

The package uses three durations. They are design choices for frequent interactions, informed by [Carbon’s motion guidance](https://v10.carbondesignsystem.com/guidelines/motion/overview/). Distance, frequency, and how soon the user needs to act determine which one to use.

| Interaction            | CSS duration             | Motion preset | Example                                                                                                 |
| ---------------------- | ------------------------ | ------------- | ------------------------------------------------------------------------------------------------------- |
| Direct feedback        | `--ui-fast` · 110 ms     | `feedback`    | A hovered button changes its existing background. The focus ring appears immediately.                   |
| Continuous movement    | `--ui-standard` · 170 ms | `ease`        | A switch thumb moves between two visible positions. An accordion chevron turns while its panel expands. |
| Small surface entering | `--ui-standard` · 170 ms | `enter`       | A menu fades in and scales from 98% to 100% around the trigger.                                         |
| Small surface leaving  | `--ui-fast` · 110 ms     | `exit`        | A dismissed dialog clears the view promptly.                                                            |
| Larger change          | `--ui-panel` · 240 ms    | `panel`       | A sidebar changes width while its contents move with it. A sheet enters over 1rem and exits in 170 ms.  |

Use the standard curve for movement between two visible positions. It accelerates quickly and settles into the destination. An entrance decelerates from the start so the surface becomes legible early. An exit accelerates away. The backdrop fades without scaling. User-controlled dragging follows the pointer without a transition delay.

The optional spring uses stiffness 380, mass 0.9 and damping 37. The critical damping value for this model is `2 × √(stiffness × mass)`, about 36.99. Starting from rest, the spring settles without repeating bounces. Choose a timed curve when two elements need to finish together.

## Applying the patterns

- Use `ui-feedback` for changes to text, fill and border colors. It leaves geometry and focus shadows out of the transition.
- Use `ui-transform` for rotation and translation. A single rotating chevron keeps a visible reference point when an accordion reverses mid-transition.
- Use `ui-popup` on a Base UI popup and `ui-backdrop` on its backdrop. [Base UI’s transition attributes](https://base-ui.com/react/handbook/animation) coordinate entry and unmounting. Skip motion for instant repositioning and trigger-aligned selects.
- Prefer transforms and opacity for floating surfaces. [The rendering pipeline](https://web.dev/articles/animations-guide) makes layout changes more expensive. An accordion needs height changes to move adjacent content, and the progress primitive sets its value through width. Limit those transitions to the specific property.

CSS variables and utilities live in [globals.css](src/styles/globals.css). The matching [Motion presets](src/lib/motion.ts) use seconds. A [test](src/tests/lib/motion.test.tsx) checks the curves and unit conversion.

## Reduced motion

[WCAG 2.3.3](https://www.w3.org/WAI/WCAG22/Understanding/animation-from-interactions) describes disabling nonessential interaction animation at level AAA. The package follows [technique C39](https://www.w3.org/WAI/WCAG22/Techniques/css/C39.html) by enabling shared transitions only when the user has no motion preference. Component-specific transitions use Tailwind motion variants. This keeps the policy local to UI components.

- Spinners, skeletons, the OTP caret and running trace effects remain still under reduced motion. With motion enabled, the skeleton pulses twice. Keep loading text or an accessible status available throughout the wait.
- The message scroller tracks changes to the media query and uses instant jumps when reduced motion is requested. [Embla merges matching breakpoints in order](https://www.embla-carousel.com/docs/v8/api/options), so the carousel places the zero-duration override last.
- For Motion components, use `MotionProvider`. Its [user preference setting](https://motion.dev/docs/react-accessibility) suppresses transform and layout animation. Opacity and color can still animate. Use `useReducedMotion` when those effects also need to stop.

## Verification

Run `pnpm --filter @swastholink/ui test`. The suite checks timing, spring damping, live scroll preference changes, and carousel breakpoint precedence. For browser checks, exercise these interactions twice, changing the system preference between runs.

1. Toggle a switch with Space, then reverse an accordion while it opens. Check the final state and keyboard focus.
2. Open a menu, dialog and sheet. Dismiss each with Escape. Confirm that the popup unmounts and focus returns to the trigger.
3. Inspect transitions in the browser animation panel. With reduced motion, confirm that no intermediate travel, pulse or spin appears. Check that the next carousel slide and the end of a message list remain reachable.
