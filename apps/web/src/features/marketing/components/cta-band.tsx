import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"

/** Closing call to action with up to two links, on a soft glow of the brand colour. */
export function CtaBand({
  title,
  description,
  primary,
  secondary,
}: {
  readonly title: string
  readonly description: string
  readonly primary: { readonly label: string; readonly href: string }
  readonly secondary?: { readonly label: string; readonly href: string }
}) {
  return (
    <Section spacing="md">
      <Container size="xl">
        <div className="relative overflow-hidden rounded-3xl bg-primary px-6 py-10 text-primary-foreground shadow-xl shadow-primary/20 sm:px-10">
          <span
            aria-hidden="true"
            className="pointer-events-none absolute -top-24 -right-16 size-64 rounded-full bg-primary-foreground/10 blur-3xl"
          />
          <span
            aria-hidden="true"
            className="pointer-events-none absolute -bottom-24 -left-10 size-56 rounded-full bg-primary-foreground/10 blur-2xl"
          />
          <div className="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div className="max-w-xl space-y-2">
              <h2 className="text-2xl font-medium tracking-tight">{title}</h2>
              <p className="text-primary-foreground/80">{description}</p>
            </div>
            <div className="flex flex-wrap gap-3">
              <ButtonLink
                variant="secondary"
                size="lg"
                className="rounded-full"
                href={primary.href}
              >
                {primary.label}
              </ButtonLink>
              {secondary ? (
                <ButtonLink
                  variant="outline"
                  size="lg"
                  href={secondary.href}
                  className="rounded-full border-primary-foreground/40 bg-transparent text-primary-foreground hover:bg-primary-foreground/10 hover:text-primary-foreground dark:bg-transparent"
                >
                  {secondary.label}
                </ButtonLink>
              ) : null}
            </div>
          </div>
        </div>
      </Container>
    </Section>
  )
}
