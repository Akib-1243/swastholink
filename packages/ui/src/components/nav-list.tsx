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
 * Multi-page hub navigation: an elevated card grid (`variant="grid"`) or a
 * tonal chevron list (`variant="list"`). Links lift and slide on hover.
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
        <Card className="gap-0 overflow-hidden rounded-3xl bg-card py-0 shadow-sm shadow-foreground/5">
          <ul className="divide-y divide-border/60">
            {links.map((link) => {
              const Icon = link.icon ? icons[link.icon] : null
              return (
                <li key={link.href}>
                  <LinkComponent
                    href={link.href}
                    className="group/nav-row flex min-h-14 items-center gap-4 px-5 py-3.5 text-foreground ui-feedback outline-none hover:bg-primary/5 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid"
                  >
                    {Icon ? (
                      <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary/20 to-primary/5 text-primary transition-shadow group-hover/nav-row:shadow-sm group-hover/nav-row:shadow-primary/20">
                        <Icon className="size-5" aria-hidden="true" />
                      </span>
                    ) : null}
                    <span className="min-w-0 flex-1">
                      <span className="block text-base leading-6 font-medium text-foreground">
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
                    <ChevronRightIcon
                      className="size-5 shrink-0 text-muted-foreground transition-transform group-hover/nav-row:translate-x-0.5 group-hover/nav-row:text-primary"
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
      <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => {
          const Icon = link.icon ? icons[link.icon] : null
          return (
            <li key={link.href}>
              <LinkComponent
                href={link.href}
                className={cn(
                  "group/nav-card flex h-full items-start gap-4 rounded-3xl bg-card p-5 text-foreground shadow-sm shadow-foreground/5 transition ui-feedback duration-300 outline-none hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid motion-reduce:transition-none"
                )}
              >
                {Icon ? (
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-primary/20 to-primary/5 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                ) : null}
                <span className="min-w-0 flex-1">
                  <span className="block text-sm leading-5 font-semibold text-foreground">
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
              </LinkComponent>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}

export { NavList }
