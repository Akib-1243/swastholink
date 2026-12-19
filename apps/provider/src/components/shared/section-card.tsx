import {
  Card,
  CardAction,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { cn } from "@swastholink/ui/lib/utils"
import type { ReactNode } from "react"

/** A titled, borderless part of a page with soft elevation. */
export function SectionCard({
  title,
  description,
  action,
  className,
  children,
}: {
  readonly title: string
  readonly description?: string
  readonly action?: ReactNode
  readonly className?: string
  readonly children: ReactNode
}) {
  return (
    <Card className={cn("rounded-3xl", className)}>
      <CardHeader>
        <CardTitle>
          <h2 className="text-base font-semibold tracking-tight">{title}</h2>
        </CardTitle>
        {description ? <CardDescription>{description}</CardDescription> : null}
        {action ? <CardAction>{action}</CardAction> : null}
      </CardHeader>
      <CardContent className="gap-6">{children}</CardContent>
    </Card>
  )
}
