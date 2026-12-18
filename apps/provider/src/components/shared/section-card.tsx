import {
  Card,
  CardAction,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { ReactNode } from "react"

/** A titled part of a page. */
export function SectionCard({
  title,
  description,
  action,
  children,
}: {
  readonly title: string
  readonly description?: string
  readonly action?: ReactNode
  readonly children: ReactNode
}) {
  return (
    <Card variant="outlined">
      <CardHeader>
        <CardTitle>
          <h2>{title}</h2>
        </CardTitle>
        {description ? <CardDescription>{description}</CardDescription> : null}
        {action ? <CardAction>{action}</CardAction> : null}
      </CardHeader>
      <CardContent className="gap-6">{children}</CardContent>
    </Card>
  )
}
