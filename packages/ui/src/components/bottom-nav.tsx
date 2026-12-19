"use client"

import * as React from "react"
import { useRender } from "@base-ui/react/use-render"
import { cn } from "cn"

/**
 * Mobile bottom navigation bar for up to five top-level destinations. A
 * floating rounded tonal dock with a soft upward shadow and no border.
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
        "flex w-full items-center justify-around gap-1 rounded-t-3xl bg-card/95 px-3 pt-2 pb-4 shadow-[0_-10px_30px_-14px] shadow-foreground/20 backdrop-blur-xl",
        className
      )}
      {...props}
    >
      {children}
    </nav>
  )
}

/**
 * Single destination inside `BottomNav`: the active icon sits in a filled
 * pill that springs into place.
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
        "ui-feedback group/bottom-nav-item flex min-h-11 min-w-16 flex-col items-center justify-center gap-1 rounded-2xl px-2 text-xs leading-4 font-medium text-muted-foreground outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid",
        active && "text-primary",
        className
      ),
      children: (
        <>
          <span
            className={cn(
              "flex h-8 w-14 items-center justify-center rounded-full transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] motion-reduce:transition-none [&_svg]:size-5 [&_svg]:shrink-0",
              active
                ? "scale-105 bg-primary text-primary-foreground shadow-md shadow-primary/30"
                : "group-hover/bottom-nav-item:bg-primary/10 group-hover/bottom-nav-item:text-primary"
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
