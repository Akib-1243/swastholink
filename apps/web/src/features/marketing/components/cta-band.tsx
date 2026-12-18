import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"

/** Closing call to action with up to two links. */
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
        <div className="flex flex-col gap-6 rounded-3xl bg-primary px-6 py-10 text-primary-foreground sm:px-10 md:flex-row md:items-center md:justify-between">
          <div className="max-w-xl space-y-2">
            <h2 className="text-2xl font-medium tracking-tight">{title}</h2>
            <p className="text-primary-foreground/80">{description}</p>
          </div>
          <div className="flex flex-wrap gap-3">
            <ButtonLink variant="secondary" size="lg" href={primary.href}>
              {primary.label}
            </ButtonLink>
            {secondary ? (
              <ButtonLink
                variant="outline"
                size="lg"
                href={secondary.href}
                className="border-primary-foreground/40 bg-transparent text-primary-foreground hover:bg-primary-foreground/10 hover:text-primary-foreground dark:bg-transparent"
              >
                {secondary.label}
              </ButtonLink>
            ) : null}
          </div>
        </div>
      </Container>
    </Section>
  )
}
