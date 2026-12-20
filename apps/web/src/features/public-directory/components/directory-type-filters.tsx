import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"

/** Chip-styled links to each profession or organization type page. */
export function DirectoryTypeFilters({
  label,
  items,
  active,
}: {
  readonly label: string
  readonly items: readonly {
    readonly href: string
    readonly label: string
    readonly value: string
  }[]
  /** `undefined` marks "All" as current. */
  readonly active?: string
}) {
  return (
    <nav aria-label={label}>
      <ul className="flex flex-wrap gap-2">
        {items.map((item) => {
          const current = item.value === (active ?? "")
          return (
            <li key={item.href}>
              <Link
                href={item.href}
                aria-current={current ? "page" : undefined}
                className={cn(
                  "inline-flex h-8 items-center rounded-full px-3.5 text-sm font-medium transition-colors outline-none focus-visible:ring-3 focus-visible:ring-ring/50",
                  current
                    ? "bg-secondary text-secondary-foreground"
                    : "bg-muted/50 text-muted-foreground hover:bg-muted hover:text-foreground"
                )}
              >
                {item.label}
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
