"use client"

import * as React from "react"
import { cva, type VariantProps } from "class-variance-authority"
import { cn } from "cn"

const iconButtonVisualVariants = cva(
  "inline-flex size-10 items-center justify-center rounded-full transition-all ui-feedback active:scale-95 [&_svg]:size-5 [&_svg]:shrink-0",
  {
    variants: {
      variant: {
        standard:
          "bg-transparent text-muted-foreground hover:bg-primary/10 hover:text-primary",
        filled:
          "bg-primary text-primary-foreground shadow-sm shadow-primary/25 hover:bg-primary/90",
        tonal: "bg-primary/10 text-primary hover:bg-primary/15",
        outlined:
          "bg-card text-foreground shadow-sm shadow-foreground/10 hover:bg-muted",
      },
    },
    defaultVariants: { variant: "standard" },
  }
)

/** 40px round icon button wrapped in a 44x44px accessible tap target. */
function IconButton({
  variant = "standard",
  className,
  children,
  disabled,
  type = "button",
  ...props
}: Omit<React.ComponentProps<"button">, "aria-label"> &
  VariantProps<typeof iconButtonVisualVariants> & { "aria-label": string }) {
  return (
    <button
      type={type}
      disabled={disabled}
      data-slot="icon-button"
      className={cn(
        "group/icon-button inline-flex size-11 shrink-0 items-center justify-center rounded-full outline-none select-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid disabled:pointer-events-none",
        className
      )}
      {...props}
    >
      <span
        className={cn(
          iconButtonVisualVariants({ variant }),
          disabled && "bg-foreground/10 text-foreground/40 shadow-none"
        )}
      >
        {children}
      </span>
    </button>
  )
}

/** Floating Action Button (56px, rounded, primary fill, soft glow). */
function Fab({
  icon,
  label,
  extended = Boolean(label),
  className,
  disabled,
  type = "button",
  ...props
}: Omit<React.ComponentProps<"button">, "children"> & {
  icon: React.ReactNode
  label?: string
  extended?: boolean
}) {
  return (
    <button
      type={type}
      disabled={disabled}
      data-slot="fab"
      className={cn(
        "inline-flex h-14 min-w-14 shrink-0 items-center justify-center gap-3 rounded-2xl bg-gradient-to-br from-primary to-primary/85 px-4 text-sm leading-5 font-semibold text-primary-foreground shadow-lg shadow-primary/30 ui-feedback outline-none select-none hover:shadow-xl hover:shadow-primary/35 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid active:scale-95 disabled:pointer-events-none disabled:bg-foreground/10 disabled:bg-none disabled:text-foreground/40 disabled:shadow-none [&_svg]:size-5 [&_svg]:shrink-0",
        extended && label && "pr-5 pl-4",
        className
      )}
      {...props}
    >
      {icon}
      {extended && label ? <span>{label}</span> : null}
    </button>
  )
}

export { IconButton, Fab, iconButtonVisualVariants }
