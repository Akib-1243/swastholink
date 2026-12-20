import {
  Avatar,
  AvatarFallback,
  AvatarImage,
} from "@swastholink/ui/components/avatar"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import { BadgeCheckIcon } from "lucide-react"
import Link from "next/link"
import type { ReactNode } from "react"

/**
 * One listing in a grid or list. The whole card is clickable through the
 * title link, so there is one tab stop and one accessible name per card;
 * an `action` sits above that link and stays its own tab stop.
 */
export function DirectoryCard({
  href,
  title,
  icon,
  initials,
  imageUrl,
  label,
  description,
  tags = [],
  verified = false,
  meta,
  footer,
  action,
  view = "grid",
}: {
  readonly href: string
  readonly title: string
  readonly icon: IconName
  /** Shown instead of the icon, such as a person's initials. */
  readonly initials?: string
  /** A published photo or logo; the initials or icon show while it loads or when it fails. */
  readonly imageUrl?: string | null
  /** Short kind, such as "Physician" or "Hospital". */
  readonly label?: string
  readonly description?: string | null
  readonly tags?: readonly string[]
  readonly verified?: boolean
  /** One short line such as the next free time. */
  readonly meta?: ReactNode
  readonly footer?: ReactNode
  /** A second link, such as "Book", above the card link. */
  readonly action?: ReactNode
  readonly view?: "grid" | "list"
}) {
  const Icon = icons[icon]
  const shown = tags.slice(0, view === "list" ? 5 : 3)
  const row = view === "list"
  return (
    <Card
      className={cn(
        "group relative h-full rounded-3xl bg-card shadow-sm shadow-foreground/5 transition duration-300 focus-within:ring-3 focus-within:ring-ring/50 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 motion-reduce:transition-none",
        row && "sm:flex-row sm:items-center"
      )}
    >
      <CardHeader
        className={cn("flex flex-row items-start gap-3", row && "sm:flex-1")}
      >
        {imageUrl ? (
          <Avatar className="size-12 shrink-0 rounded-2xl" aria-hidden="true">
            <AvatarImage
              src={imageUrl}
              alt=""
              className="rounded-2xl object-cover"
            />
            <AvatarFallback className="rounded-2xl bg-primary/10 text-sm font-semibold text-primary">
              {initials ?? <Icon className="size-5" />}
            </AvatarFallback>
          </Avatar>
        ) : (
          <span
            className="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-sm font-semibold text-primary shadow-sm shadow-foreground/5"
            aria-hidden="true"
          >
            {initials ?? <Icon className="size-5" />}
          </span>
        )}
        <div className="min-w-0 space-y-1">
          <div className="flex flex-wrap items-center gap-1.5">
            {label ? <Badge variant="outline">{label}</Badge> : null}
            {verified ? (
              <Badge variant="secondary">
                <BadgeCheckIcon aria-hidden="true" />
                Verified
              </Badge>
            ) : null}
          </div>
          <CardTitle>
            <h2 className="text-base font-medium">
              <Link
                href={href}
                className="outline-none after:absolute after:inset-0 hover:underline"
              >
                {title}
              </Link>
            </h2>
          </CardTitle>
          {meta ? (
            <p className="text-sm text-muted-foreground">{meta}</p>
          ) : null}
        </div>
      </CardHeader>
      {description || shown.length > 0 || footer || action ? (
        <CardContent
          className={cn(
            "space-y-3 text-sm text-muted-foreground",
            row && "sm:max-w-sm sm:py-4"
          )}
        >
          {description ? (
            <p className={cn(!row && "line-clamp-2")}>{description}</p>
          ) : null}
          {shown.length > 0 ? (
            <ul className="flex flex-wrap gap-1.5" aria-label="Details">
              {shown.map((tag) => (
                <li key={tag}>
                  <Badge variant="secondary">{tag}</Badge>
                </li>
              ))}
              {tags.length > shown.length ? (
                <li>
                  <Badge variant="ghost">
                    +{tags.length - shown.length} more
                  </Badge>
                </li>
              ) : null}
            </ul>
          ) : null}
          {footer}
          {action ? (
            <div className="relative z-10 flex flex-wrap gap-2">{action}</div>
          ) : null}
        </CardContent>
      ) : null}
    </Card>
  )
}
