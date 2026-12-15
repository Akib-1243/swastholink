import Link from "next/link"

/** Navigation only: each destination page and the API check access themselves. */
export function SectionLinks({
  label,
  links,
}: {
  readonly label: string
  readonly links: readonly { readonly label: string; readonly href: string }[]
}) {
  return (
    <nav aria-label={label}>
      <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => (
          <li key={link.href}>
            <Link
              href={link.href}
              className="block rounded-lg border bg-card p-4 font-medium text-card-foreground hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
            >
              {link.label}
            </Link>
          </li>
        ))}
      </ul>
    </nav>
  )
}
