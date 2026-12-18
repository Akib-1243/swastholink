"use client"

import * as React from "react"
import { cn } from "cn"
import { CheckIcon, ChevronDownIcon } from "lucide-react"

/**
 * Material 3 filter/choice chip (32px visual height inside a 44px tap target).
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
        "group/chip inline-flex min-h-11 shrink-0 items-center justify-center rounded-sm outline-none select-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid disabled:pointer-events-none",
        className
      )}
      {...props}
    >
      <span
        className={cn(
          "sl-state inline-flex h-8 items-center gap-2 rounded-sm px-4 text-sm leading-5 font-medium whitespace-nowrap transition-[background-color,color,border-color,padding] duration-(--dur-short) ease-(--ease-standard) [&_svg]:size-[18px] [&_svg]:shrink-0",
          selected
            ? "bg-secondary-container pl-2 text-on-secondary-container"
            : "border border-outline bg-transparent text-ink-muted",
          disabled && "border-foreground/12 bg-foreground/12 text-foreground/38"
        )}
      >
        {selected ? (
          <CheckIcon
            aria-hidden="true"
            className="animate-[sl-pop_var(--dur-short)_var(--ease-spring)] motion-reduce:animate-none"
          />
        ) : (
          leading
        )}
        <span>{children}</span>
        {trailing ??
          (hasMenu ? <ChevronDownIcon aria-hidden="true" /> : null)}
      </span>
    </button>
  )
}

export { Chip }
