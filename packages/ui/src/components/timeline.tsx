import type { ReactNode } from "react"
import { cn } from "../lib/utils"

export interface TimelineItem {
  readonly id: string
  readonly title: ReactNode
  readonly time?: ReactNode
  readonly description?: ReactNode
  readonly aside?: ReactNode
  readonly tone?: "default" | "done" | "alert" | "muted"
}

const dot = {
  default: "bg-primary",
  done: "bg-success",
  alert: "bg-destructive",
  muted: "bg-muted-foreground/40",
} as const

/** Events in order, joined by a line: visits, doses, steps of a request. */
export function Timeline({
  items,
  label,
  className,
}: {
  readonly items: readonly TimelineItem[]
  readonly label: string
  readonly className?: string
}) {
  return (
    <ol aria-label={label} className={cn("relative space-y-5", className)}>
      {items.map((item, index) => (
        <li
          key={item.id}
          className="relative grid grid-cols-[1rem_minmax(0,1fr)_auto] gap-x-4"
        >
          {index < items.length - 1 ? (
            <span
              aria-hidden="true"
              className="absolute top-5 bottom-[-1.25rem] left-[0.4375rem] w-px bg-border"
            />
          ) : null}
          <span
            aria-hidden="true"
            className={cn(
              "mt-1.5 size-3.5 rounded-full ring-4 ring-background",
              dot[item.tone ?? "default"]
            )}
          />
          <div className="min-w-0 space-y-0.5">
            {item.time ? (
              <p className="text-xs text-muted-foreground">{item.time}</p>
            ) : null}
            <div className="font-medium break-words">{item.title}</div>
            {item.description ? (
              <div className="text-sm text-muted-foreground">
                {item.description}
              </div>
            ) : null}
          </div>
          {item.aside ? <div className="self-start">{item.aside}</div> : null}
        </li>
      ))}
    </ol>
  )
}
