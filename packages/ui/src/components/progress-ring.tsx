import type { ReactNode } from "react"
import { cn } from "../lib/utils"

/** A circle that fills to show how much of something is done. */
export function ProgressRing({
  value,
  max,
  label,
  children,
  size = 96,
  className,
}: {
  readonly value: number
  readonly max: number
  readonly label: string
  readonly children?: ReactNode
  readonly size?: number
  readonly className?: string
}) {
  const stroke = 8
  const radius = (size - stroke) / 2
  const length = 2 * Math.PI * radius
  const share = max > 0 ? Math.min(1, Math.max(0, value / max)) : 0

  return (
    <div
      role="img"
      aria-label={label}
      className={cn(
        "relative inline-flex shrink-0 items-center justify-center",
        className
      )}
      style={{ width: size, height: size }}
    >
      <svg width={size} height={size} className="-rotate-90" aria-hidden="true">
        <circle
          cx={size / 2}
          cy={size / 2}
          r={radius}
          fill="none"
          strokeWidth={stroke}
          className="stroke-muted"
        />
        <circle
          cx={size / 2}
          cy={size / 2}
          r={radius}
          fill="none"
          strokeWidth={stroke}
          strokeLinecap="round"
          strokeDasharray={length}
          strokeDashoffset={length * (1 - share)}
          className="stroke-primary transition-[stroke-dashoffset] duration-500 motion-reduce:transition-none"
        />
      </svg>
      <span className="absolute inset-0 flex flex-col items-center justify-center text-center">
        {children}
      </span>
    </div>
  )
}
