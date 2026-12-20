"use client"

import * as React from "react"
import { cn } from "cn"
import { SearchIcon } from "lucide-react"

/**
 * Pill search bar (48px): a soft tonal field that lifts to a card with a
 * primary glow on hover or focus-within.
 */
function SearchBar({
  trailing,
  className,
  inputClassName,
  placeholder = "Search",
  ...props
}: Omit<React.ComponentProps<"input">, "type"> & {
  trailing?: React.ReactNode
  inputClassName?: string
}) {
  return (
    <div
      data-slot="search-bar"
      className={cn(
        "flex h-12 w-full items-center gap-3 rounded-full bg-muted/70 px-4 text-base leading-6 text-foreground shadow-sm shadow-foreground/5 ui-feedback focus-within:bg-card focus-within:shadow-lg focus-within:ring-2 focus-within:shadow-primary/15 focus-within:ring-primary/30 hover:bg-card hover:shadow-lg hover:shadow-primary/10",
        className
      )}
    >
      <SearchIcon aria-hidden="true" className="size-5 shrink-0 text-primary" />
      <input
        type="search"
        placeholder={placeholder}
        className={cn(
          "min-w-0 flex-1 bg-transparent text-base leading-6 text-foreground outline-none placeholder:text-muted-foreground",
          inputClassName
        )}
        {...props}
      />
      {trailing ? (
        <div className="flex shrink-0 items-center gap-1 text-muted-foreground">
          {trailing}
        </div>
      ) : null}
    </div>
  )
}

export { SearchBar }
