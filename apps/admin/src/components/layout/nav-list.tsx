"use client"

import Link from "next/link"
import { Card } from "@swastholink/ui/components/card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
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
 * Hub navigation for admin pages: borderless elevated cards whose children
 * fade and rise in sequence on mount, or one tonal chevron list.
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
        <Card className="gap-0 overflow-hidden rounded-3xl bg-card py-0">
          <MotionList as="ul" className="divide-y divide-border/60">
            {links.map((link) => {
              const Icon = link.icon ? icons[link.icon] : null
              return (
                <MotionItem key={link.href}>
                  <Link
                    href={link.href}
                    className="ui-feedback group flex min-h-16 items-center gap-4 px-5 py-3.5 outline-none hover:bg-primary/5 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-solid focus-visible:outline-ring"
                  >
                    {Icon ? (
                      <span className="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-primary/20 to-primary/5 text-primary transition-shadow group-hover:shadow-sm group-hover:shadow-primary/20">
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
                    <ChevronRight
                      className="size-5 shrink-0 text-muted-foreground transition-transform group-hover:translate-x-0.5 group-hover:text-primary"
                      aria-hidden="true"
                    />
                  </Link>
                </MotionItem>
              )
            })}
          </MotionList>
        </Card>
      </nav>
    )
  }

  return (
    <nav aria-label={label} className={className}>
      <MotionList as="div" className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => {
          const Icon = link.icon ? icons[link.icon] : null
          return (
            <MotionItem key={link.href} as="div" className="h-full">
              <Link
                href={link.href}
                className={cn(
                  "ui-feedback group flex h-full items-start gap-4 rounded-3xl bg-card p-5 shadow-sm shadow-foreground/5 outline-none",
                  "transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10",
                  "focus-visible:outline-2 focus-visible:outline-ring"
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
                <ChevronRight
                  className="mt-0.5 size-4 shrink-0 text-muted-foreground opacity-0 transition-all group-hover:translate-x-0.5 group-hover:opacity-100 group-focus-visible:opacity-100"
                  aria-hidden="true"
                />
              </Link>
            </MotionItem>
          )
        })}
      </MotionList>
    </nav>
  )
}
