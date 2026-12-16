import type * as React from "react"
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
    <Card size="sm" className={className}>
      <CardContent className="flex-row items-start justify-between">
        <dl className="min-w-0 space-y-1">
          <dt className="text-sm text-muted-foreground">{label}</dt>
          <dd className="text-2xl font-semibold tracking-tight tabular-nums">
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
          <Icon
            className="size-5 shrink-0 text-muted-foreground"
            aria-hidden="true"
          />
        ) : null}
      </CardContent>
    </Card>
  )
}
