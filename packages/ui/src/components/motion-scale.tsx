import * as React from "react"
import { cn } from "cn"

const MOTION_DURATIONS = [
  {
    token: "--ui-fast",
    label: "Fast",
    ms: "110ms",
    usage: "Hover, press, state layers",
  },
  {
    token: "--ui-standard",
    label: "Standard",
    ms: "170ms",
    usage: "Enter, in-place moves, popovers",
  },
  {
    token: "--ui-panel",
    label: "Panel",
    ms: "240ms",
    usage: "Sheets, dialogs, large panels",
  },
] as const

const MOTION_CURVES = [
  {
    token: "--ui-ease",
    label: "ease",
    subtitle: "standard",
    usage: "Movement within the screen",
  },
  {
    token: "--ui-enter",
    label: "enter",
    subtitle: "decelerate",
    usage: "Elements arriving",
  },
  {
    token: "--ui-exit",
    label: "exit",
    subtitle: "accelerate",
    usage: "Elements leaving",
  },
] as const

/**
 * Reference display of SwasthoLink's motion tokens. Hover a row to see its
 * duration or curve; reduced motion stops everything.
 */
function MotionScale({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="motion-scale"
      className={cn(
        "flex flex-col gap-6 rounded-3xl bg-card p-6 shadow-sm shadow-foreground/5",
        className
      )}
      {...props}
    >
      <div className="flex flex-col gap-2">
        <div className="text-sm font-semibold text-foreground">Durations</div>
        {MOTION_DURATIONS.map((item) => (
          <div
            key={item.token}
            className="group flex items-center gap-4 rounded-2xl bg-muted/50 px-4 py-3"
            title={item.token}
          >
            <div className="w-44 shrink-0">
              <div className="text-sm font-medium text-foreground">
                {item.label}
                <span className="ml-2 font-mono text-xs font-normal text-primary">
                  {item.ms}
                </span>
              </div>
              <div className="text-xs text-muted-foreground">{item.usage}</div>
            </div>
            <div className="relative h-2 min-w-0 flex-1 overflow-hidden rounded-full bg-muted">
              <div
                aria-hidden="true"
                className="h-full w-full origin-left scale-x-0 rounded-full bg-primary transition-transform group-hover:scale-x-100 motion-reduce:transition-none"
                style={{
                  transitionDuration: `var(${item.token})`,
                  transitionTimingFunction: "var(--ui-ease)",
                }}
              />
            </div>
          </div>
        ))}
      </div>

      <div className="flex flex-col gap-2">
        <div className="text-sm font-semibold text-foreground">
          Easing curves
        </div>
        {MOTION_CURVES.map((item) => (
          <div
            key={item.token}
            className="group flex items-center gap-4 rounded-2xl bg-muted/50 px-4 py-3"
            title={item.token}
          >
            <div className="w-44 shrink-0">
              <div className="text-sm font-medium text-foreground">
                {item.label}
                <span className="ml-2 text-xs font-normal text-muted-foreground">
                  {item.subtitle}
                </span>
              </div>
              <div className="text-xs text-muted-foreground">{item.usage}</div>
            </div>
            <div className="relative h-8 min-w-0 flex-1 rounded-full bg-muted p-1">
              <div
                aria-hidden="true"
                className="size-6 rounded-full bg-primary shadow-md shadow-primary/30 transition-transform group-hover:translate-x-[calc(100cqw-1.5rem)] motion-reduce:transition-none"
                style={{
                  transitionDuration: "var(--ui-panel)",
                  transitionTimingFunction: `var(${item.token})`,
                }}
              />
            </div>
          </div>
        ))}
        <p className="m-0 text-sm text-muted-foreground">
          Each curve moves a dot the same distance. Hover a row to replay it;
          reduced motion turns the movement off.
        </p>
      </div>
    </div>
  )
}

export { MotionScale, MOTION_DURATIONS, MOTION_CURVES }
