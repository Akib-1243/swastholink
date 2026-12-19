import Link from "next/link"
import { Card } from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"

export interface NavListItem {
  readonly label: string
  readonly href: string
  readonly description?: string
  readonly meta?: string
  readonly icon?: IconName
}

/**
 * Hub navigation for portal pages. Built from the UI package card and icon
 * primitives so it uses the portal's own theme tokens.
 */
export function NavList({
  label,
  links,
  variant = "grid",
  className,
}: {
  readonly label: string
  readonly links: readonly NavListItem[]
  readonly variant?: "grid" | "list"
  readonly className?: string
}) {
  const ChevronRight = icons["chevron-right"]

  if (variant === "list") {
    return (
      <nav aria-label={label} className={className}>
        <Card className="gap-0 border border-border py-0">
          <ul className="divide-y divide-border">
            {links.map((link) => {
              const Icon = link.icon ? icons[link.icon] : null
              return (
                <li key={link.href}>
                  <Link
                    href={link.href}
                    className="ui-feedback group flex min-h-16 items-center gap-4 px-4 py-3 outline-none hover:bg-muted/60 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-solid focus-visible:outline-ring"
                  >
                    {Icon ? (
                      <span className="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <Icon className="size-5" aria-hidden="true" />
                      </span>
                    ) : null}
                    <span className="min-w-0 flex-1">
                      <span className="block text-base leading-6 text-foreground">
                        {link.label}
                      </span>
                      {link.description ? (
                        <span className="block text-sm leading-5 text-muted-foreground">
                          {link.description}
                        </span>
                      ) : null}
                    </span>
                    {link.meta ? (
                      <span className="shrink-0 text-sm text-muted-foreground">
                        {link.meta}
                      </span>
                    ) : null}
                    <ChevronRight
                      className="size-5 shrink-0 text-muted-foreground transition-transform group-hover:translate-x-0.5"
                      aria-hidden="true"
                    />
                  </Link>
                </li>
              )
            })}
          </ul>
        </Card>
      </nav>
    )
  }

  return (
    <nav aria-label={label} className={className}>
      <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => {
          const Icon = link.icon ? icons[link.icon] : null
          return (
            <li key={link.href} className="h-full">
              <Link
                href={link.href}
                className={cn(
                  "ui-feedback group flex h-full items-start gap-3 rounded-xl border border-border bg-card p-4 outline-none",
                  "hover:border-primary/40 hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-ring"
                )}
              >
                {Icon ? (
                  <span className="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                ) : null}
                <span className="min-w-0 flex-1">
                  <span className="block text-sm leading-5 font-medium text-foreground">
                    {link.label}
                  </span>
                  {link.description ? (
                    <span className="mt-1 block text-sm leading-5 text-muted-foreground">
                      {link.description}
                    </span>
                  ) : null}
                </span>
                {link.meta ? (
                  <span className="shrink-0 text-xs font-medium text-muted-foreground">
                    {link.meta}
                  </span>
                ) : null}
                <ChevronRight
                  className="mt-0.5 size-4 shrink-0 text-muted-foreground opacity-0 transition-all group-hover:translate-x-0.5 group-hover:opacity-100 group-focus-visible:opacity-100"
                  aria-hidden="true"
                />
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
