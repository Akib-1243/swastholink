import { cn } from "../lib/utils"

/**
 * Where one measured value falls against its normal range. The shaded band is
 * the normal range; the dot is the value, red when it falls outside.
 */
export function RangeBar({
  value,
  low,
  high,
  className,
}: {
  readonly value: number
  readonly low: number
  readonly high: number
  readonly className?: string
}) {
  const span = high - low || Math.abs(high) || 1
  const min = Math.min(low - span * 0.5, value)
  const max = Math.max(high + span * 0.5, value)
  const at = (n: number) => ((n - min) / (max - min || 1)) * 100
  const outside = value < low || value > high

  return (
    <div className={cn("w-full space-y-1", className)} aria-hidden="true">
      <div className="relative h-2 rounded-full bg-muted">
        <div
          className="absolute inset-y-0 rounded-full bg-primary/25"
          style={{ left: `${at(low)}%`, width: `${at(high) - at(low)}%` }}
        />
        <div
          className={cn(
            "absolute top-1/2 size-3.5 -translate-x-1/2 -translate-y-1/2 rounded-full shadow-md ring-2 shadow-primary/30 ring-background",
            outside ? "bg-destructive" : "bg-primary"
          )}
          style={{ left: `${at(value)}%` }}
        />
      </div>
      <div className="relative h-4 text-[11px] text-muted-foreground tabular-nums">
        <span
          className="absolute -translate-x-1/2"
          style={{ left: `${at(low)}%` }}
        >
          {low}
        </span>
        <span
          className="absolute -translate-x-1/2"
          style={{ left: `${at(high)}%` }}
        >
          {high}
        </span>
      </div>
    </div>
  )
}
