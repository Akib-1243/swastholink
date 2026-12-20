import { cn } from "cn"
import type { ReactNode } from "react"
import { Skeleton } from "./skeleton"

/**
 * A few skeleton shapes that copy the real components: a card is `Card` (no
 * border, `rounded-2xl`, soft shadow, 24px padding), and buttons and fields
 * are `h-9`. They hold no health logic and work in server components.
 */

/** The surface of `Card`. */
const card = "rounded-2xl bg-card shadow-sm shadow-foreground/5"

/** Widths that repeat in a fixed order, so rows look natural and server and browser agree. */
const lineWidths = ["w-3/4", "w-2/3", "w-5/6", "w-1/2"] as const

function times(count: number): number[] {
  return Array.from({ length: Math.max(0, count) }, (_, index) => index)
}

/**
 * The one wrapper every skeleton sits in. It tells screen readers once that
 * something is loading and hides the grey boxes themselves from them.
 */
function LoadingRegion({
  label = "Loading",
  className,
  children,
}: {
  /** What is loading, such as "Loading appointments". */
  readonly label?: string
  readonly className?: string
  readonly children: ReactNode
}) {
  return (
    <div
      data-slot="loading-region"
      role="status"
      aria-live="polite"
      aria-busy="true"
      className={className}
    >
      <span className="sr-only">{label}</span>
      <div aria-hidden="true" className="contents">
        {children}
      </div>
    </div>
  )
}

/** Cards in a grid, such as featured listings. */
function CardGridSkeleton({
  count = 6,
  columns = 3,
  className,
}: {
  readonly count?: number
  readonly columns?: 2 | 3 | 4
  readonly className?: string
}) {
  return (
    <ul
      className={cn(
        "grid gap-4 sm:grid-cols-2",
        columns === 3 && "lg:grid-cols-3",
        columns === 4 && "lg:grid-cols-4",
        className
      )}
    >
      {times(count).map((index) => (
        <li key={index} className={cn(card, "flex flex-col gap-4 p-6")}>
          <div className="flex items-center gap-3">
            <Skeleton className="size-12 shrink-0 rounded-2xl" />
            <div className="min-w-0 flex-1 space-y-2">
              <Skeleton className={cn("h-4", lineWidths[index % 4])} />
              <Skeleton className="h-3 w-1/3" />
            </div>
          </div>
          <div className="space-y-2">
            <Skeleton className="h-3 w-full" />
            <Skeleton className="h-3 w-1/2" />
          </div>
        </li>
      ))}
    </ul>
  )
}

/** Rows of a list, each a card with a round icon, a title and a line of detail. */
function ListSkeleton({
  rows = 4,
  className,
}: {
  readonly rows?: number
  readonly className?: string
}) {
  return (
    <ul className={cn("space-y-3", className)}>
      {times(rows).map((index) => (
        <li key={index} className={cn(card, "flex items-center gap-4 p-6")}>
          <Skeleton className="size-11 shrink-0 rounded-full" />
          <div className="min-w-0 flex-1 space-y-2">
            <Skeleton className={cn("h-4", lineWidths[index % 4])} />
            <Skeleton className="h-3 w-1/3" />
          </div>
        </li>
      ))}
    </ul>
  )
}

/** A form in a card: labels with their fields, and the button at the end. */
function FormSkeleton({
  fields = 4,
  className,
}: {
  readonly fields?: number
  readonly className?: string
}) {
  return (
    <div className={cn(card, "space-y-6 p-6", className)}>
      <div className="space-y-5">
        {times(fields).map((index) => (
          <div key={index} className="space-y-2">
            <Skeleton className="h-3 w-28" />
            <Skeleton className="h-9 w-full" />
          </div>
        ))}
      </div>
      <Skeleton className="h-9 w-32" />
    </div>
  )
}

export { CardGridSkeleton, FormSkeleton, ListSkeleton, LoadingRegion }
