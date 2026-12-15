import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default function HealthcarePage() {
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
      <PageHeader
        title="Healthcare"
        description="Explore healthcare resources."
      />
      <SectionLinks
        label="Healthcare"
        links={[
          { label: "Professionals", href: routes.healthcare.professionals },
          { label: "Organizations", href: routes.healthcare.organizations },
          { label: "Specialties", href: routes.healthcare.specialties },
          { label: "Services", href: routes.healthcare.services },
          { label: "Tests", href: routes.healthcare.tests },
          { label: "Packages", href: routes.healthcare.packages },
        ]}
      />
    </Container>
  )
}
