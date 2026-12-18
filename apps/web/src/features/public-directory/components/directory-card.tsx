import { Badge } from "@swastholink/ui/components/badge"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"
import type { ReactNode } from "react"

/**
 * One listing in a grid. The whole card is clickable through the title link,
 * so there is one tab stop and one accessible name per card.
 */
export function DirectoryCard({
  href,
  title,
  icon,
  label,
  description,
  tags = [],
  footer,
}: {
  readonly href: string
  readonly title: string
  readonly icon: IconName
  /** Short kind, such as "Physician" or "Hospital". */
  readonly label?: string
  readonly description?: string | null
  readonly tags?: readonly string[]
  readonly footer?: ReactNode
}) {
  const Icon = icons[icon]
  const shown = tags.slice(0, 3)
  return (
    <Card className="relative h-full transition-shadow focus-within:ring-3 focus-within:ring-ring/50 hover:shadow-md">
      <CardHeader className="flex flex-row items-start gap-3">
        <span className="flex size-10 shrink-0 items-center justify-center rounded-full bg-secondary text-secondary-foreground" aria-hidden="true">
          <Icon className="size-5" />
        </span>
        <div className="min-w-0 space-y-1">
          {label ? <Badge variant="outline">{label}</Badge> : null}
          <CardTitle>
            <h2 className="text-base font-medium">
              <Link href={href} className="outline-none after:absolute after:inset-0 hover:underline">
                {title}
              </Link>
            </h2>
          </CardTitle>
        </div>
      </CardHeader>
      {description || shown.length > 0 || footer ? (
        <CardContent className="space-y-3 text-sm text-muted-foreground">
          {description ? <p className="line-clamp-2">{description}</p> : null}
          {shown.length > 0 ? (
            <ul className="flex flex-wrap gap-1.5" aria-label="Details">
              {shown.map((tag) => (
                <li key={tag}>
                  <Badge variant="secondary">{tag}</Badge>
                </li>
              ))}
              {tags.length > shown.length ? (
                <li>
                  <Badge variant="ghost">+{tags.length - shown.length} more</Badge>
                </li>
              ) : null}
            </ul>
          ) : null}
          {footer}
        </CardContent>
      ) : null}
    </Card>
  )
}
