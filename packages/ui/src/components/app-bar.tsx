"use client"

import * as React from "react"
import { cn } from "cn"

import {
  Command,
  CommandDialog,
  CommandEmpty,
  CommandGroup,
  CommandInput,
  CommandItem,
  CommandList,
} from "@swastholink/ui/components/command"
import { icons, type IconName } from "@swastholink/ui/icons"

/** The 64px top app bar: leading, centred search and trailing slots. */
function AppBar({
  className,
  leading,
  search,
  trailing,
  ...props
}: Omit<React.ComponentProps<"header">, "children"> & {
  leading?: React.ReactNode
  search?: React.ReactNode
  trailing?: React.ReactNode
}) {
  return (
    <header
      data-slot="app-bar"
      className={cn(
        "sticky top-0 z-20 flex h-16 shrink-0 items-center gap-2 bg-background/85 px-2 shadow-sm shadow-foreground/5 backdrop-blur-xl sm:px-4",
        className
      )}
      {...props}
    >
      <div className="flex min-w-0 shrink-0 items-center gap-1 lg:min-w-(--sidebar-width) lg:pr-4">
        {leading}
      </div>
      <div className="flex min-w-0 flex-1 justify-center">{search}</div>
      <div className="flex shrink-0 items-center gap-1">{trailing}</div>
    </header>
  )
}

export interface AppSearchItem {
  readonly title: string
  readonly href: string
  readonly icon?: IconName
  readonly description?: string
  readonly keywords?: readonly string[]
}

export interface AppSearchGroup {
  readonly label: string
  readonly items: readonly AppSearchItem[]
}

interface RecentSearchEntry {
  readonly title: string
  readonly href: string
  readonly icon?: IconName
}

function readRecentEntries(
  storageKey: string | undefined
): RecentSearchEntry[] {
  if (!storageKey || typeof window === "undefined") {
    return []
  }
  try {
    const raw = window.localStorage.getItem(storageKey)
    if (!raw) {
      return []
    }
    const parsed: unknown = JSON.parse(raw)
    if (!Array.isArray(parsed)) {
      return []
    }
    return parsed
      .filter(
        (entry): entry is RecentSearchEntry =>
          typeof entry === "object" &&
          entry !== null &&
          typeof (entry as Record<string, unknown>).title === "string" &&
          typeof (entry as Record<string, unknown>).href === "string"
      )
      .slice(0, 5)
  } catch {
    return []
  }
}

function writeRecentEntry(
  storageKey: string | undefined,
  entry: RecentSearchEntry
): RecentSearchEntry[] {
  const next = [
    entry,
    ...readRecentEntries(storageKey).filter((item) => item.href !== entry.href),
  ].slice(0, 5)
  if (storageKey && typeof window !== "undefined") {
    try {
      window.localStorage.setItem(storageKey, JSON.stringify(next))
    } catch {
      // Ignore storage quota or private browsing errors.
    }
  }
  return next
}

/**
 * A pill search field that opens a palette of the app's own destinations.
 * Navigation only: each destination still checks access itself.
 */
function AppSearch({
  groups,
  onNavigate,
  placeholder = "Search",
  storageKey,
  className,
}: {
  groups: readonly AppSearchGroup[]
  onNavigate: (href: string) => void
  placeholder?: string
  storageKey?: string
  className?: string
}) {
  const [open, setOpen] = React.useState(false)
  const [recent, setRecent] = React.useState<RecentSearchEntry[]>([])
  const SearchIcon = icons.search

  const validHrefs = React.useMemo(() => {
    const set = new Set<string>()
    for (const group of groups) {
      for (const item of group.items) {
        set.add(item.href)
      }
    }
    return set
  }, [groups])

  const openPalette = React.useCallback(() => {
    setRecent(readRecentEntries(storageKey))
    setOpen(true)
  }, [storageKey])

  React.useEffect(() => {
    const onKeyDown = (event: KeyboardEvent) => {
      if (event.key === "k" && (event.metaKey || event.ctrlKey)) {
        event.preventDefault()
        setOpen((value) => {
          const next = !value
          if (next) {
            setRecent(readRecentEntries(storageKey))
          }
          return next
        })
      }
    }
    window.addEventListener("keydown", onKeyDown)
    return () => window.removeEventListener("keydown", onKeyDown)
  }, [storageKey])

  const visibleRecent = React.useMemo(
    () => recent.filter((entry) => validHrefs.has(entry.href)),
    [recent, validHrefs]
  )

  const handleSelect = (item: AppSearchItem) => {
    setRecent(
      writeRecentEntry(storageKey, {
        title: item.title,
        href: item.href,
        icon: item.icon,
      })
    )
    setOpen(false)
    onNavigate(item.href)
  }

  return (
    <>
      <button
        type="button"
        data-slot="app-search"
        aria-haspopup="dialog"
        onClick={openPalette}
        className={cn(
          "flex h-12 w-full max-w-[720px] min-w-0 items-center gap-3 rounded-full bg-muted/70 px-4 text-left text-base text-muted-foreground shadow-sm shadow-foreground/5 ui-feedback outline-none hover:bg-card hover:text-foreground hover:shadow-lg hover:shadow-primary/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid max-sm:size-10 max-sm:justify-center max-sm:bg-transparent max-sm:px-0 max-sm:shadow-none",
          className
        )}
      >
        <SearchIcon
          className="size-5 shrink-0 text-primary"
          aria-hidden="true"
        />
        <span className="truncate max-sm:sr-only">{placeholder}</span>
      </button>
      <CommandDialog
        open={open}
        onOpenChange={setOpen}
        title={placeholder}
        description="Go to a page"
      >
        <Command>
          <CommandInput placeholder={placeholder} />
          <CommandList>
            <CommandEmpty>No matching pages.</CommandEmpty>
            {visibleRecent.length > 0 ? (
              <CommandGroup heading="Recent">
                {visibleRecent.map((item) => {
                  const Icon = icons[item.icon ?? "history"]
                  return (
                    <CommandItem
                      key={`recent-${item.href}`}
                      value={`Recent ${item.title}`}
                      onSelect={() => handleSelect(item)}
                    >
                      <Icon aria-hidden="true" />
                      {item.title}
                    </CommandItem>
                  )
                })}
              </CommandGroup>
            ) : null}
            {groups.map((group) => (
              <CommandGroup key={group.label} heading={group.label}>
                {group.items.map((item) => {
                  const Icon = icons[item.icon ?? "chevron-right"]
                  const searchValue = [
                    group.label,
                    item.title,
                    item.description ?? "",
                    ...(item.keywords ?? []),
                  ]
                    .filter(Boolean)
                    .join(" ")
                  return (
                    <CommandItem
                      key={item.href}
                      value={searchValue}
                      onSelect={() => handleSelect(item)}
                    >
                      <Icon aria-hidden="true" />
                      <span>{item.title}</span>
                    </CommandItem>
                  )
                })}
              </CommandGroup>
            ))}
          </CommandList>
        </Command>
      </CommandDialog>
    </>
  )
}

export { AppBar, AppSearch }
