import { ButtonLink } from "@swastholink/ui/components/button"
import { Card, CardContent, CardFooter } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import type { LinkCard } from "../types/content"

/** One card per audience, each with a single next step. */
export function AudienceCards({ items }: { readonly items: readonly LinkCard[] }) {
  return (
    <ul className="grid gap-4 md:grid-cols-3">
      {items.map((item) => {
        const Icon = icons[item.icon]
        return (
          <li key={item.title} className="min-w-0">
            <Card className="h-full">
              <CardContent className="flex-1 space-y-3">
                <Icon className="size-7 text-primary" aria-hidden="true" />
                <h3 className="text-lg font-medium text-foreground">{item.title}</h3>
                <p className="text-sm text-muted-foreground">{item.description}</p>
              </CardContent>
              <CardFooter>
                <ButtonLink variant="outline" href={item.href}>
                  {item.linkLabel}
                </ButtonLink>
              </CardFooter>
            </Card>
          </li>
        )
      })}
    </ul>
  )
}
