"use client"

import * as React from "react"
import { cn } from "cn"
import { SearchIcon } from "lucide-react"

/**
 * Pill search bar (48px, `surface-container-high`) that lifts to `surface-raised` + `shadow-1` on hover.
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
        "flex h-12 w-full items-center gap-3 rounded-full bg-surface-container-high px-4 text-base leading-6 text-ink transition-[background-color,box-shadow] duration-(--dur-short) ease-(--ease-standard) focus-within:bg-surface-raised focus-within:shadow-1 focus-within:ring-2 focus-within:ring-primary hover:bg-surface-raised hover:shadow-1 dark:focus-within:shadow-none dark:hover:shadow-none",
        className
      )}
    >
      <SearchIcon
        aria-hidden="true"
        className="size-6 shrink-0 text-ink-muted"
      />
      <input
        type="search"
        placeholder={placeholder}
        className={cn(
          "min-w-0 flex-1 bg-transparent text-base leading-6 text-ink outline-none placeholder:text-ink-muted",
          inputClassName
        )}
        {...props}
      />
      {trailing ? (
        <div className="flex shrink-0 items-center gap-1 text-ink-muted">
          {trailing}
        </div>
      ) : null}
    </div>
  )
}

export { SearchBar }
