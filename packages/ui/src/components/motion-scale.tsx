import * as React from "react"
import { cn } from "cn"
import { Button } from "./button"

const MOTION_DURATIONS = [
  { token: "--dur-fast", label: "Fast", ms: "100ms", usage: "State layers" },
  {
    token: "--dur-short",
    label: "Short",
    ms: "200ms",
    usage: "Chips, checks, tooltips",
  },
  {
    token: "--dur-medium",
    label: "Medium",
    ms: "300ms",
    usage: "Menus, tabs, snackbars",
  },
  {
    token: "--dur-ripple",
    label: "Ripple",
    ms: "450ms",
    usage: "Material press ripple",
  },
  {
    token: "--dur-long",
    label: "Long",
    ms: "500ms",
    usage: "Dialogs, sheets, transitions",
  },
  {
    token: "--dur-cinematic",
    label: "Cinematic",
    ms: "900ms",
    usage: "Chart lines, first-load reveals",
  },
] as const

const MOTION_CURVES = [
  {
    token: "--ease-standard",
    label: "ease-standard",
    subtitle: "emphasized",
    usage: "Movement within screen",
  },
  {
    token: "--ease-enter",
    label: "ease-enter",
    subtitle: "emphasized decelerate",
    usage: "Arrivals",
  },
  {
    token: "--ease-exit",
    label: "ease-exit",
    subtitle: "emphasized accelerate",
    usage: "Departures",
  },
  {
    token: "--ease-spring",
    label: "ease-spring",
    subtitle: "expressive spring",
    usage: "Switches, checks, likes",
  },
] as const

/**
 * Reference display of SwasthoLink's Material 3 duration and easing tokens.
 */
function MotionScale({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="motion-scale"
      className={cn(
        "flex flex-col gap-4 rounded-md border border-outline-variant bg-surface-raised p-4",
        className
      )}
      {...props}
    >
      <div className="flex flex-col gap-3">
        {MOTION_CURVES.map((curve) => (
          <div key={curve.token} className="flex items-center gap-4">
            <span className="caption w-[150px] shrink-0 text-ink-muted">
              {curve.label}
              <br />
              {curve.subtitle}
            </span>
            <div className="relative h-9 flex-1 rounded-full bg-surface-container-high p-1">
              <div
                aria-hidden="true"
                className="absolute top-1 left-1 size-7 rounded-full bg-primary motion-reduce:animate-none"
                style={{
                  animation: `sl-mv var(--dur-long) var(${curve.token}) infinite alternate`,
                }}
              />
            </div>
          </div>
        ))}
        <p className="caption m-0 text-ink-muted">
          Each ball runs the same distance with a different Material curve.
          Press the button to see the ripple. Reduced motion stops all of it.
        </p>
        <Button className="self-start">Press for ripple</Button>
      </div>

      <div className="grid gap-3 sm:grid-cols-2">
        <div className="flex flex-col gap-2">
          <div className="title-small text-ink">Durations</div>
          {MOTION_DURATIONS.map((item) => (
            <div
              key={item.token}
              className="flex items-center justify-between gap-3 rounded-sm bg-surface-container px-3 py-2"
            >
              <div className="min-w-0">
                <div className="label text-ink">{item.label}</div>
                <div className="caption text-ink-muted">{item.usage}</div>
              </div>
              <span className="code shrink-0 text-primary">{item.ms}</span>
            </div>
          ))}
        </div>
        <div className="flex flex-col gap-2">
          <div className="title-small text-ink">Easing curves</div>
          {MOTION_CURVES.map((item) => (
            <div
              key={item.token}
              className="flex items-center justify-between gap-3 rounded-sm bg-surface-container px-3 py-2"
            >
              <div className="min-w-0">
                <div className="label text-ink">{item.label}</div>
                <div className="caption text-ink-muted">{item.usage}</div>
              </div>
              <span className="code shrink-0 text-ink-muted">{item.token}</span>
            </div>
          ))}
        </div>
      </div>
    </div>
  )
}

export { MotionScale, MOTION_DURATIONS, MOTION_CURVES }
