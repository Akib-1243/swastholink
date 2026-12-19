import { ButtonLink } from "@swastholink/ui/components/button"
import { Card, CardContent, CardFooter } from "@swastholink/ui/components/card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { icons } from "@swastholink/ui/icons"
import type { LinkCard } from "../types/content"

/** One card per audience, each with a single next step. */
export function AudienceCards({ items }: { readonly items: readonly LinkCard[] }) {
  return (
    <MotionList as="ul" className="grid gap-4 md:grid-cols-3">
      {items.map((item) => {
        const Icon = icons[item.icon]
        return (
          <MotionItem key={item.title} as="li" className="h-full">
            <Card className="h-full rounded-3xl transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10">
              <CardContent className="flex-1 space-y-3">
                <span
                  className="flex size-12 items-center justify-center rounded-2xl bg-primary/10 text-primary"
                  aria-hidden="true"
                >
                  <Icon className="size-6" />
                </span>
                <h3 className="text-lg font-semibold text-foreground">{item.title}</h3>
                <p className="text-sm text-muted-foreground">{item.description}</p>
              </CardContent>
              <CardFooter>
                <ButtonLink variant="outline" className="rounded-full" href={item.href}>
                  {item.linkLabel}
                </ButtonLink>
              </CardFooter>
            </Card>
          </MotionItem>
        )
      })}
    </MotionList>
  )
}
