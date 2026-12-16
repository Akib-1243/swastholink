import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"

export interface SectionLink {
  readonly label: string
  readonly href: string
  readonly description?: string
  readonly icon?: IconName
}

/** Navigation only: each destination page and the API check access themselves. */
export function SectionLinks({
  label,
  links,
}: {
  readonly label: string
  readonly links: readonly SectionLink[]
}) {
  return (
    <nav aria-label={label}>
      <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => {
          const Icon = link.icon ? icons[link.icon] : null
          return (
            <li key={link.href}>
              <Link
                href={link.href}
                className="flex h-full items-start gap-3 rounded-lg border bg-card p-4 text-card-foreground hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
              >
                {Icon ? (
                  <Icon
                    className="mt-0.5 size-5 shrink-0 text-muted-foreground"
                    aria-hidden="true"
                  />
                ) : null}
                <span className="min-w-0">
                  <span className="block font-medium">{link.label}</span>
                  {link.description ? (
                    <span className="mt-1 block text-sm text-muted-foreground">
                      {link.description}
                    </span>
                  ) : null}
                </span>
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
