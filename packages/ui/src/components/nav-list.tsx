import * as React from "react"
import { cn } from "cn"
import { ChevronRightIcon } from "lucide-react"
import { Card } from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"

export interface NavListItem {
  readonly label: string
  readonly href: string
  readonly description?: string
  readonly meta?: string
  readonly icon?: IconName
}

export type NavListLinkElement = React.ElementType<{
  href: string
  className?: string
  children: React.ReactNode
}>

/**
 * Multi-page hub navigation rendered as either a responsive M3 card grid
 * (`variant="grid"`) or a Google Account-style chevron list (`variant="list"`).
 */
function NavList({
  label,
  links,
  variant = "grid",
  LinkComponent = "a",
  className,
}: {
  readonly label: string
  readonly links: readonly NavListItem[]
  readonly variant?: "grid" | "list"
  readonly LinkComponent?: NavListLinkElement
  readonly className?: string
}) {
  if (variant === "list") {
    return (
      <nav aria-label={label} className={className}>
        <Card className="py-0">
          <ul className="divide-y divide-outline-variant">
            {links.map((link) => {
              const Icon = link.icon ? icons[link.icon] : null
              return (
                <li key={link.href}>
                  <LinkComponent
                    href={link.href}
                    className="sl-state flex min-h-14 items-center gap-4 px-4 py-3 text-ink outline-none focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid"
                  >
                    {Icon ? (
                      <Icon
                        className="size-6 shrink-0 text-ink-muted"
                        aria-hidden="true"
                      />
                    ) : null}
                    <span className="min-w-0 flex-1">
                      <span className="block text-base leading-6 font-normal text-ink">
                        {link.label}
                      </span>
                      {link.description ? (
                        <span className="block text-sm leading-5 text-ink-muted">
                          {link.description}
                        </span>
                      ) : null}
                    </span>
                    {link.meta ? (
                      <span className="shrink-0 text-sm text-ink-muted">
                        {link.meta}
                      </span>
                    ) : null}
                    <ChevronRightIcon
                      className="size-5 shrink-0 text-ink-muted"
                      aria-hidden="true"
                    />
                  </LinkComponent>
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
            <li key={link.href}>
              <LinkComponent
                href={link.href}
                className={cn(
                  "sl-state flex h-full items-start gap-3 rounded-md border border-outline-variant bg-surface-raised p-4 text-ink outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid"
                )}
              >
                {Icon ? (
                  <Icon
                    className="mt-0.5 size-5 shrink-0 text-ink-muted"
                    aria-hidden="true"
                  />
                ) : null}
                <span className="min-w-0 flex-1">
                  <span className="block text-sm leading-5 font-medium text-ink">
                    {link.label}
                  </span>
                  {link.description ? (
                    <span className="mt-1 block text-sm leading-5 text-ink-muted">
                      {link.description}
                    </span>
                  ) : null}
                </span>
                {link.meta ? (
                  <span className="shrink-0 text-xs font-medium text-ink-muted">
                    {link.meta}
                  </span>
                ) : null}
              </LinkComponent>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}

export { NavList }
