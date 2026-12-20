import { Card, CardContent } from "@swastholink/ui/components/card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import type { FeatureItem } from "../types/content"

/** Icon, title and one sentence per item, rising in one after another. Display only. */
export function FeatureGrid({
  items,
  columns = 4,
}: {
  readonly items: readonly FeatureItem[]
  readonly columns?: 2 | 3 | 4
}) {
  return (
    <MotionList
      as="ul"
      className={cn(
        "grid gap-4 sm:grid-cols-2",
        columns === 3 && "lg:grid-cols-3",
        columns === 4 && "lg:grid-cols-4"
      )}
    >
      {items.map((item) => {
        const Icon = icons[item.icon]
        return (
          <MotionItem key={item.title} as="li" className="h-full">
            <Card className="h-full rounded-3xl transition duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 motion-reduce:transition-none">
              <CardContent className="space-y-3">
                <span
                  className="flex size-11 items-center justify-center rounded-2xl bg-primary/10 text-primary"
                  aria-hidden="true"
                >
                  <Icon className="size-5" />
                </span>
                <h3 className="text-base font-semibold text-foreground">
                  {item.title}
                </h3>
                <p className="text-sm text-muted-foreground">
                  {item.description}
                </p>
              </CardContent>
            </Card>
          </MotionItem>
        )
      })}
    </MotionList>
  )
}
