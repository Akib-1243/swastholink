/**
 * A tiny line with no axes, for showing which way a value is moving.
 * Drawn as plain SVG so it costs nothing to render on the server.
 */
export function Sparkline({
  values,
  className,
  color = "var(--chart-1)",
}: {
  readonly values: readonly number[]
  readonly className?: string
  readonly color?: string
}) {
  if (values.length < 2) return null
  const width = 100
  const height = 32
  const min = Math.min(...values)
  const max = Math.max(...values)
  const range = max - min || 1
  const points = values
    .map(
      (v, i) =>
        `${(i / (values.length - 1)) * width},${height - 2 - ((v - min) / range) * (height - 4)}`
    )
    .join(" ")
  const last = points.split(" ").at(-1)?.split(",") ?? ["0", "0"]

  return (
    <svg
      viewBox={`0 0 ${width} ${height}`}
      preserveAspectRatio="none"
      className={className ?? "h-8 w-full"}
      aria-hidden="true"
    >
      <polyline
        points={points}
        fill="none"
        stroke={color}
        strokeWidth={2}
        vectorEffect="non-scaling-stroke"
        strokeLinejoin="round"
        strokeLinecap="round"
      />
      <circle cx={last[0]} cy={last[1]} r={2.5} fill={color} />
    </svg>
  )
}
