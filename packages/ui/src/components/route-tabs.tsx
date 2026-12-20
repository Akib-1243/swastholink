"use client"

import * as React from "react"
import { cn } from "cn"
import { ChevronLeftIcon, ChevronRightIcon } from "lucide-react"
import { IconButton } from "@swastholink/ui/components/icon-button"
import {
  motion,
  motionTransitions,
  useReducedMotion,
} from "@swastholink/ui/lib/motion"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"

export interface RouteTab {
  readonly label: string
  readonly href: string
  /** "exact" for a tab whose path begins the paths of the others. */
  readonly match?: "exact"
}

export type RouteTabLinkElement = React.ElementType<{
  href: string
  "aria-current"?: "page"
  className?: string
  children: React.ReactNode
}>

/**
 * Route-backed horizontal tab strip for sibling pages in one section.
 * Borderless tonal pill rail; the active pill glides between tabs with a
 * shared layout animation (a plain fade when reduced motion is on).
 */
function RouteTabs({
  label,
  tabs,
  pathname,
  LinkComponent = "a",
  className,
}: {
  readonly label: string
  readonly tabs: readonly RouteTab[]
  readonly pathname: string
  readonly LinkComponent?: RouteTabLinkElement
  readonly className?: string
}) {
  const scrollerRef = React.useRef<HTMLDivElement | null>(null)
  const [canScrollLeft, setCanScrollLeft] = React.useState(false)
  const [canScrollRight, setCanScrollRight] = React.useState(false)
  const reduce = useReducedMotion()

  const syncScrollState = React.useCallback(() => {
    const el = scrollerRef.current
    if (!el) {
      return
    }
    setCanScrollLeft(el.scrollLeft > 1)
    setCanScrollRight(el.scrollLeft + el.clientWidth < el.scrollWidth - 1)
  }, [])

  React.useEffect(() => {
    const el = scrollerRef.current
    if (!el) {
      return
    }
    syncScrollState()
    el.addEventListener("scroll", syncScrollState, { passive: true })

    if (typeof ResizeObserver === "undefined") {
      return () => {
        el.removeEventListener("scroll", syncScrollState)
      }
    }

    const observer = new ResizeObserver(syncScrollState)
    observer.observe(el)
    return () => {
      el.removeEventListener("scroll", syncScrollState)
      observer.disconnect()
    }
  }, [syncScrollState, tabs])

  React.useEffect(() => {
    const activeEl = scrollerRef.current?.querySelector<HTMLElement>(
      '[aria-current="page"]'
    )
    if (!activeEl || typeof activeEl.scrollIntoView !== "function") {
      return
    }
    const reduced =
      typeof window !== "undefined" &&
      typeof window.matchMedia === "function" &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches
    activeEl.scrollIntoView({
      inline: "nearest",
      block: "nearest",
      behavior: reduced ? "instant" : "smooth",
    })
  }, [pathname, tabs])

  const scrollTabs = React.useCallback((direction: -1 | 1) => {
    const el = scrollerRef.current
    if (!el) {
      return
    }
    const reduced =
      typeof window !== "undefined" &&
      typeof window.matchMedia === "function" &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches
    el.scrollBy({
      left: direction * 240,
      behavior: reduced ? "instant" : "smooth",
    })
  }, [])

  return (
    <nav
      data-slot="route-tabs"
      aria-label={label}
      className={cn("relative flex items-center gap-2", className)}
    >
      {canScrollLeft ? (
        <IconButton
          aria-label="Scroll tabs left"
          variant="tonal"
          onClick={() => scrollTabs(-1)}
          className="bg-card text-muted-foreground shadow-md shadow-foreground/10"
        >
          <ChevronLeftIcon aria-hidden="true" />
        </IconButton>
      ) : null}

      <div
        ref={scrollerRef}
        className="min-w-0 flex-1 [scrollbar-width:none] overflow-x-auto rounded-full bg-muted/60 p-1"
      >
        <ul className="flex items-center gap-1">
          {tabs.map((tab) => {
            const active = isHrefNavigationActive(pathname, tab.href, tab.match)
            return (
              <li key={tab.href}>
                <LinkComponent
                  href={tab.href}
                  aria-current={active ? "page" : undefined}
                  className={cn(
                    "relative inline-flex h-10 shrink-0 items-center justify-center rounded-full px-4 text-sm leading-5 font-medium whitespace-nowrap ui-feedback outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid",
                    active
                      ? "text-primary"
                      : "text-muted-foreground hover:bg-card/60 hover:text-foreground"
                  )}
                >
                  {active ? (
                    <motion.span
                      aria-hidden="true"
                      layoutId={reduce ? undefined : "route-tabs-active"}
                      className="pointer-events-none absolute inset-0 rounded-full bg-card shadow-sm shadow-foreground/10"
                      transition={motionTransitions.spring}
                    />
                  ) : null}
                  <span className="relative z-10">{tab.label}</span>
                </LinkComponent>
              </li>
            )
          })}
        </ul>
      </div>

      {canScrollRight ? (
        <IconButton
          aria-label="Scroll tabs right"
          variant="tonal"
          onClick={() => scrollTabs(1)}
          className="bg-card text-muted-foreground shadow-md shadow-foreground/10"
        >
          <ChevronRightIcon aria-hidden="true" />
        </IconButton>
      ) : null}
    </nav>
  )
}

export { RouteTabs }
