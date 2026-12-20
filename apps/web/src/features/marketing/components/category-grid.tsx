import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import type { LinkCard } from "../types/content"

/** Six directory entry points. Each tile is one link, rising in one after another. */
export function CategoryGrid({
  items,
}: {
  readonly items: readonly LinkCard[]
}) {
  return (
    <MotionList
      as="ul"
      className="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6"
    >
      {items.map((item) => {
        const Icon = icons[item.icon]
        return (
          <MotionItem key={item.href} as="li" className="h-full">
            <Link
              href={item.href}
              className="flex h-full flex-col gap-3 rounded-2xl bg-card p-4 text-card-foreground shadow-sm shadow-foreground/5 transition duration-300 outline-none hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 focus-visible:ring-3 focus-visible:ring-ring/50 motion-reduce:transition-none"
            >
              <span
                className="flex size-10 items-center justify-center rounded-xl bg-primary/10 text-primary"
                aria-hidden="true"
              >
                <Icon className="size-5" />
              </span>
              <span className="font-medium">{item.title}</span>
              <span className="text-sm text-muted-foreground">
                {item.description}
              </span>
            </Link>
          </MotionItem>
        )
      })}
    </MotionList>
  )
}
