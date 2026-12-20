import Link from "next/link"

export function RelatedLinks({
  title = "Related topics",
  links,
}: {
  readonly title?: string
  readonly links: readonly { readonly href: string; readonly label: string }[]
}) {
  if (links.length === 0) return null
  return (
    <nav
      aria-label={title}
      className="space-y-3 rounded-xl border border-border bg-card p-4"
    >
      <h2 className="text-sm font-medium text-muted-foreground">{title}</h2>
      <ul className="space-y-2">
        {links.map((link) => (
          <li key={link.href}>
            <Link
              href={link.href}
              className="text-primary underline-offset-4 hover:underline"
            >
              {link.label}
            </Link>
          </li>
        ))}
      </ul>
    </nav>
  )
}
