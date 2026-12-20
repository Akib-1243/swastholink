import { ButtonLink } from "@swastholink/ui/components/button"
import { Card, CardContent, CardFooter } from "@swastholink/ui/components/card"

/** "Browse by …": one card per kind of listing, each opening its own list. */
export function TypeBrowser({
  id,
  title,
  items,
}: {
  readonly id: string
  readonly title: string
  readonly items: readonly {
    readonly label: string
    readonly description: string
    readonly href: string
  }[]
}) {
  return (
    <section aria-labelledby={id} className="space-y-4">
      <h2
        id={id}
        className="text-2xl font-medium tracking-tight text-foreground"
      >
        {title}
      </h2>
      <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {items.map((item) => (
          <li key={item.href} className="min-w-0">
            <Card className="h-full">
              <CardContent className="flex-1 space-y-1">
                <h3 className="text-base font-medium text-foreground">
                  {item.label}
                </h3>
                <p className="text-sm text-muted-foreground">
                  {item.description}
                </p>
              </CardContent>
              <CardFooter>
                <ButtonLink variant="outline" size="sm" href={item.href}>
                  See all
                </ButtonLink>
              </CardFooter>
            </Card>
          </li>
        ))}
      </ul>
    </section>
  )
}
