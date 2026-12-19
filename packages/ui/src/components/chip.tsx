"use client"

import * as React from "react"
import { cn } from "cn"
import { CheckIcon, ChevronDownIcon } from "lucide-react"
import { motion, motionTransitions } from "@swastholink/ui/lib/motion"

/**
 * Filter/choice chip: a pill inside a 44px tap target. Selected chips fill
 * with the primary colour and pop the check mark in with a small spring.
 */
function Chip({
  selected = false,
  hasMenu = false,
  leading,
  trailing,
  children,
  className,
  disabled,
  type = "button",
  ...props
}: React.ComponentProps<"button"> & {
  selected?: boolean
  hasMenu?: boolean
  leading?: React.ReactNode
  trailing?: React.ReactNode
}) {
  return (
    <button
      type={type}
      disabled={disabled}
      data-slot="chip"
      data-selected={selected ? "true" : undefined}
      aria-pressed={selected}
      className={cn(
        "group/chip inline-flex min-h-11 shrink-0 items-center justify-center rounded-full outline-none select-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid disabled:pointer-events-none",
        className
      )}
      {...props}
    >
      <span
        className={cn(
          "ui-feedback inline-flex h-8 items-center gap-2 rounded-full px-3.5 text-sm leading-5 font-medium whitespace-nowrap shadow-sm transition-all [&_svg]:size-4 [&_svg]:shrink-0",
          selected
            ? "bg-primary pl-2.5 text-primary-foreground shadow-primary/25"
            : "bg-muted text-muted-foreground shadow-foreground/5 group-hover/chip:bg-primary/10 group-hover/chip:text-primary",
          disabled && "bg-foreground/10 text-foreground/40 shadow-none"
        )}
      >
        {selected ? (
          <motion.span
            key="check"
            aria-hidden="true"
            initial={{ scale: 0.5, opacity: 0 }}
            animate={{ scale: 1, opacity: 1 }}
            transition={motionTransitions.springy}
            className="inline-flex"
          >
            <CheckIcon aria-hidden="true" />
          </motion.span>
        ) : (
          leading
        )}
        <span>{children}</span>
        {trailing ?? (hasMenu ? <ChevronDownIcon aria-hidden="true" /> : null)}
      </span>
    </button>
  )
}

export { Chip }
