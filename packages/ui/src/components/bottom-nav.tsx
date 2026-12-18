"use client"

import * as React from "react"
import { useRender } from "@base-ui/react/use-render"
import { cn } from "cn"

/**
 * Mobile bottom navigation bar for up to five top-level destinations.
 */
function BottomNav({
  className,
  children,
  ...props
}: React.ComponentProps<"nav">) {
  return (
    <nav
      data-slot="bottom-nav"
      aria-label={props["aria-label"] ?? "Primary navigation"}
      className={cn(
        "flex w-full items-center justify-around border-t border-outline-variant bg-surface-container px-2 pt-3 pb-4",
        className
      )}
      {...props}
    >
      {children}
    </nav>
  )
}

/**
 * Single destination inside `BottomNav` with a 56x32px pill indicator.
 */
function BottomNavItem({
  active = false,
  icon,
  label,
  href,
  className,
  render,
  ...props
}: Omit<useRender.ComponentProps<"button">, "children"> & {
  active?: boolean
  icon: React.ReactNode
  label: string
  href?: string
}) {
  const defaultElement = href ? (
    <a href={href} />
  ) : (
    <button type="button" />
  )

  return useRender({
    defaultTagName: href ? "a" : "button",
    render: render ?? defaultElement,
    props: {
      "data-slot": "bottom-nav-item",
      "data-active": active ? "true" : undefined,
      "aria-current": active ? "page" : undefined,
      className: cn(
        "group/bottom-nav-item flex min-h-11 min-w-16 flex-col items-center justify-center gap-1 rounded-sm px-2 text-xs leading-4 font-medium tracking-[0.5px] text-ink-muted outline-none transition-colors duration-(--dur-short) ease-(--ease-standard) focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid",
        active && "text-ink",
        className
      ),
      children: (
        <>
          <span
            className={cn(
              "sl-state flex h-8 w-14 items-center justify-center rounded-full transition-colors duration-(--dur-medium) ease-(--ease-standard) [&_svg]:size-6 [&_svg]:shrink-0",
              active && "bg-secondary-container text-on-secondary-container"
            )}
          >
            {icon}
          </span>
          <span className="truncate">{label}</span>
        </>
      ),
      ...props,
    },
  })
}

export { BottomNav, BottomNavItem }
