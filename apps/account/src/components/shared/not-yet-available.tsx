import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"

export interface Alternative {
  readonly label: string
  readonly description: string
  readonly href: string
  readonly icon: IconName
}

/**
 * A feature the service does not offer yet, said plainly, with what the person
 * can do today instead. Never a form that cannot work.
 */
export function NotYetAvailable({
  icon,
  title,
  description,
  alternatives,
}: {
  readonly icon: IconName
  readonly title: string
  readonly description: string
  readonly alternatives: readonly Alternative[]
}) {
  const Icon = icons[icon]
  return (
    <div className="space-y-6">
      <Card>
        <CardContent className="flex flex-col items-center gap-3 py-10 text-center">
          <span className="flex size-14 items-center justify-center rounded-2xl bg-muted text-muted-foreground">
            <Icon className="size-7" aria-hidden="true" />
          </span>
          <span className="rounded-full bg-muted px-3 py-1 text-xs font-medium text-muted-foreground">
            Not available yet
          </span>
          <h2 className="text-lg font-semibold">{title}</h2>
          <p className="max-w-md text-sm text-muted-foreground">
            {description}
          </p>
        </CardContent>
      </Card>
      {alternatives.length > 0 ? (
        <section className="space-y-3">
          <h2 className="text-sm font-semibold text-muted-foreground">
            What you can do now
          </h2>
          <ul className="grid gap-3 sm:grid-cols-2">
            {alternatives.map((item) => {
              const ItemIcon = icons[item.icon]
              return (
                <li key={item.href}>
                  <Link
                    href={item.href}
                    className={cn(
                      "flex h-full items-start gap-3 rounded-xl border bg-card p-4 shadow-sm ui-feedback hover:border-primary/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    )}
                  >
                    <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                      <ItemIcon className="size-5" aria-hidden="true" />
                    </span>
                    <span className="min-w-0">
                      <span className="block font-medium">{item.label}</span>
                      <span className="block text-sm text-muted-foreground">
                        {item.description}
                      </span>
                    </span>
                  </Link>
                </li>
              )
            })}
          </ul>
        </section>
      ) : null}
    </div>
  )
}
