import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import type { LinkCard } from "../types/content"

/** Six directory entry points. Each tile is one link. */
export function CategoryGrid({ items }: { readonly items: readonly LinkCard[] }) {
  return (
    <ul className="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
      {items.map((item) => {
        const Icon = icons[item.icon]
        return (
          <li key={item.href}>
            <Link
              href={item.href}
              className="flex h-full flex-col gap-3 rounded-xl bg-card p-4 text-card-foreground outline-none transition-shadow hover:shadow-md focus-visible:ring-3 focus-visible:ring-ring/50"
            >
              <Icon className="size-6 text-primary" aria-hidden="true" />
              <span className="font-medium">{item.title}</span>
              <span className="text-sm text-muted-foreground">{item.description}</span>
            </Link>
          </li>
        )
      })}
    </ul>
  )
}
