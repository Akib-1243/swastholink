"use client"

import * as React from "react"
import { cva, type VariantProps } from "class-variance-authority"
import { cn } from "cn"

const iconButtonVisualVariants = cva(
  "sl-state inline-flex size-10 items-center justify-center rounded-full transition-[background-color,color,box-shadow] duration-(--dur-fast) ease-(--ease-standard) [&_svg]:size-6 [&_svg]:shrink-0",
  {
    variants: {
      variant: {
        standard: "bg-transparent text-ink-muted",
        filled: "bg-primary text-on-primary",
        tonal: "bg-secondary-container text-on-secondary-container",
        outlined: "border border-outline bg-transparent text-ink-muted",
      },
    },
    defaultVariants: {
      variant: "standard",
    },
  }
)

/**
 * 40px Material 3 round icon button wrapped in a 44x44px accessible tap target.
 */
function IconButton({
  variant = "standard",
  className,
  children,
  disabled,
  type = "button",
  ...props
}: Omit<React.ComponentProps<"button">, "aria-label"> &
  VariantProps<typeof iconButtonVisualVariants> & {
    "aria-label": string
  }) {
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
          disabled &&
            "border-transparent bg-foreground/12 text-foreground/38 shadow-none"
        )}
      >
        {children}
      </span>
    </button>
  )
}

/**
 * Material 3 Floating Action Button (56px, `radius-lg`, `primary-container`, `shadow-2`).
 */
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
        "sl-state inline-flex h-14 min-w-14 shrink-0 items-center justify-center gap-3 rounded-lg bg-primary-container px-4 text-sm leading-5 font-medium text-on-primary-container shadow-2 outline-none select-none transition-[box-shadow,background-color] duration-(--dur-short) ease-(--ease-standard) hover:shadow-3 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid disabled:pointer-events-none disabled:bg-foreground/12 disabled:text-foreground/38 disabled:shadow-none dark:shadow-none dark:hover:shadow-none [&_svg]:size-6 [&_svg]:shrink-0",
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
