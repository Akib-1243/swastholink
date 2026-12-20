import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"
import type { ReactNode } from "react"

/** A page band with an h2 heading, an optional lead and its content. */
export function MarketingSection({
  id,
  title,
  description,
  variant = "default",
  children,
}: {
  readonly id: string
  readonly title: string
  readonly description?: string
  readonly variant?: "default" | "muted"
  readonly children?: ReactNode
}) {
  return (
    <Section variant={variant} aria-labelledby={id}>
      <Container size="xl" className="space-y-6">
        <div className="max-w-2xl space-y-2">
          <h2
            id={id}
            className="text-2xl font-medium tracking-tight text-foreground sm:text-3xl"
          >
            {title}
          </h2>
          {description ? (
            <p className="text-base text-muted-foreground">{description}</p>
          ) : null}
        </div>
        {children}
      </Container>
    </Section>
  )
}
