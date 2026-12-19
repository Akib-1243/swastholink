"use client"

import * as RechartsPrimitive from "recharts"
import {
  ChartContainer,
  ChartTooltip,
  ChartTooltipContent,
  type ChartConfig,
} from "./chart"

export interface TrendPoint {
  readonly label: string
  readonly value: number | null
}

/**
 * One series over time, as bars or a line, in the design system's chart colour.
 * A null value is a gap, never a zero.
 */
export function TrendChart({
  data,
  seriesLabel,
  kind = "bar",
  color = "var(--chart-1)",
  className,
}: {
  readonly data: readonly TrendPoint[]
  readonly seriesLabel: string
  readonly kind?: "bar" | "line" | "area"
  readonly color?: string
  readonly className?: string
}) {
  const config = { value: { label: seriesLabel, color } } satisfies ChartConfig
  const rows = data.map((point) => ({ ...point }))
  const axes = (
    <>
      <RechartsPrimitive.CartesianGrid vertical={false} />
      <RechartsPrimitive.XAxis
        dataKey="label"
        tickLine={false}
        axisLine={false}
        tickMargin={8}
      />
      <RechartsPrimitive.YAxis
        tickLine={false}
        axisLine={false}
        width={32}
        allowDecimals={false}
      />
      <ChartTooltip cursor={false} content={<ChartTooltipContent />} />
    </>
  )

  return (
    <ChartContainer
      config={config}
      className={className ?? "aspect-auto h-56 w-full"}
      role="img"
      aria-label={`${seriesLabel} chart`}
    >
      {kind === "line" ? (
        <RechartsPrimitive.LineChart data={rows}>
          {axes}
          <RechartsPrimitive.Line
            dataKey="value"
            type="monotone"
            stroke="var(--color-value)"
            strokeWidth={2}
            dot={{ r: 3 }}
            connectNulls={false}
          />
        </RechartsPrimitive.LineChart>
      ) : kind === "area" ? (
        <RechartsPrimitive.AreaChart data={rows}>
          {axes}
          <RechartsPrimitive.Area
            dataKey="value"
            type="monotone"
            stroke="var(--color-value)"
            fill="var(--color-value)"
            fillOpacity={0.15}
            strokeWidth={2}
          />
        </RechartsPrimitive.AreaChart>
      ) : (
        <RechartsPrimitive.BarChart data={rows}>
          {axes}
          <RechartsPrimitive.Bar
            dataKey="value"
            fill="var(--color-value)"
            radius={[6, 6, 0, 0]}
            maxBarSize={40}
          />
        </RechartsPrimitive.BarChart>
      )}
    </ChartContainer>
  )
}
