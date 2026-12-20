import type * as React from "react"
import { cn } from "cn"
import { icons, type IconName } from "../icons"
import { Card, CardContent } from "./card"

export interface StatCardProps {
  readonly label: string
  /** Leave out while the number is unknown; a missing number is never shown as 0. */
  readonly value?: React.ReactNode
  readonly note?: string
  readonly icon?: IconName
  readonly className?: string
}

export function StatCard({
  label,
  value,
  note,
  icon,
  className,
}: StatCardProps) {
  const Icon = icon ? icons[icon] : null

  return (
    <Card
      size="sm"
      className={cn(
        "rounded-3xl shadow-sm shadow-foreground/5 transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transition-none",
        className
      )}
    >
      <CardContent className="flex-row items-start justify-between">
        <dl className="min-w-0 space-y-1">
          <dt className="text-sm text-muted-foreground">{label}</dt>
          <dd className="text-3xl font-semibold tracking-tight text-foreground tabular-nums">
            {value ?? (
              <>
                <span aria-hidden="true">—</span>
                <span className="sr-only">Not available</span>
              </>
            )}
          </dd>
          {note ? (
            <dd className="text-xs text-muted-foreground">{note}</dd>
          ) : null}
        </dl>
        {Icon ? (
          <span
            className="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-primary/20 to-primary/5 text-primary"
            aria-hidden="true"
          >
            <Icon className="size-5" />
          </span>
        ) : null}
      </CardContent>
    </Card>
  )
}
