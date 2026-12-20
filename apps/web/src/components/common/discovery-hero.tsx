import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"
import type { Crumb } from "./page-breadcrumb"
import { PageIntro } from "./page-intro"

/**
 * The band at the top of each directory page: breadcrumb, the one h1,
 * and a short lead. Searching happens only on the search page.
 */
export function DiscoveryHero({
  title,
  description,
  breadcrumb,
}: {
  readonly title: string
  readonly description: string
  readonly breadcrumb?: readonly Crumb[]
}) {
  return (
    <Section spacing="md" variant="muted">
      <Container size="xl" className="space-y-6">
        <PageIntro
          title={title}
          description={description}
          breadcrumb={breadcrumb}
        />
      </Container>
    </Section>
  )
}
