import Link from "next/link"

/** Navigation only: resource access and data authorization remain on destination pages and API. */
export function SectionEntry({
  title,
  description,
  links,
}: {
  readonly title: string
  readonly description: string
  readonly links: readonly { readonly label: string; readonly href: string }[]
}) {
  return (
    <section
      className="mx-auto w-full max-w-5xl space-y-6 p-4 md:p-8"
      aria-labelledby="section-title"
    >
      <header className="space-y-2">
        <h1
          id="section-title"
          className="text-2xl font-semibold tracking-tight"
        >
          {title}
        </h1>
        <p className="text-sm text-muted-foreground">{description}</p>
      </header>
      <nav aria-label={title}>
        <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
          {links.map(({ label, href }) => (
            <li key={href}>
              <Link
                href={href}
                className="block rounded-lg border bg-card p-4 font-medium text-card-foreground hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
              >
                {label}
              </Link>
            </li>
          ))}
        </ul>
      </nav>
    </section>
  )
}
