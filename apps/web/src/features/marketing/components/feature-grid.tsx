import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import type { FeatureItem } from "../types/content"

/** Icon, title and one sentence per item. Display only. */
export function FeatureGrid({
  items,
  columns = 4,
}: {
  readonly items: readonly FeatureItem[]
  readonly columns?: 2 | 3 | 4
}) {
  return (
    <ul
      className={cn(
        "grid gap-4 sm:grid-cols-2",
        columns === 3 && "lg:grid-cols-3",
        columns === 4 && "lg:grid-cols-4"
      )}
    >
      {items.map((item) => {
        const Icon = icons[item.icon]
        return (
          <li key={item.title} className="min-w-0">
            <Card className="h-full">
              <CardContent className="space-y-3">
                <span className="flex size-10 items-center justify-center rounded-full bg-secondary text-secondary-foreground" aria-hidden="true">
                  <Icon className="size-5" />
                </span>
                <h3 className="text-base font-medium text-foreground">{item.title}</h3>
                <p className="text-sm text-muted-foreground">{item.description}</p>
              </CardContent>
            </Card>
          </li>
        )
      })}
    </ul>
  )
}
