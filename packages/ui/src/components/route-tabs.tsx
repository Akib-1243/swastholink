"use client"

import * as React from "react"
import { cn } from "cn"
import { ChevronLeftIcon, ChevronRightIcon } from "lucide-react"
import { IconButton } from "@swastholink/ui/components/icon-button"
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
 * Route-backed Material 3 horizontal tab strip for sibling pages in one section.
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
      className={cn(
        "relative flex items-center border-b border-outline-variant",
        className
      )}
    >
      {canScrollLeft ? (
        <IconButton
          aria-label="Scroll tabs left"
          onClick={() => scrollTabs(-1)}
          className="bg-background"
        >
          <ChevronLeftIcon aria-hidden="true" />
        </IconButton>
      ) : null}

      <div
        ref={scrollerRef}
        className="[scrollbar-width:none] min-w-0 flex-1 overflow-x-auto"
      >
        <ul className="flex items-center">
          {tabs.map((tab) => {
            const active = isHrefNavigationActive(pathname, tab.href, tab.match)
            return (
              <li key={tab.href}>
                <LinkComponent
                  href={tab.href}
                  aria-current={active ? "page" : undefined}
                  className={cn(
                    "sl-state relative inline-flex h-12 shrink-0 items-center justify-center px-4 text-sm leading-5 font-medium whitespace-nowrap outline-none transition-colors duration-(--dur-fast) ease-(--ease-standard) focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid",
                    active ? "text-primary" : "text-ink-muted hover:text-ink"
                  )}
                >
                  {tab.label}
                  <span
                    aria-hidden="true"
                    className={cn(
                      "pointer-events-none absolute inset-x-4 bottom-0 h-[3px] rounded-t-[3px] bg-primary motion-safe:transition-opacity motion-safe:duration-(--dur-medium) motion-safe:ease-(--ease-enter)",
                      active ? "opacity-100" : "opacity-0"
                    )}
                  />
                </LinkComponent>
              </li>
            )
          })}
        </ul>
      </div>

      {canScrollRight ? (
        <IconButton
          aria-label="Scroll tabs right"
          onClick={() => scrollTabs(1)}
          className="bg-background"
        >
          <ChevronRightIcon aria-hidden="true" />
        </IconButton>
      ) : null}
    </nav>
  )
}

export { RouteTabs }
