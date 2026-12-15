import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default function ProfessionalsPage() {
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Professionals"
        description="Navigate professional governance."
      />
      <SectionLinks
        label="Professionals"
        links={[
          { label: "Pending", href: routes.professionals.pending },
          { label: "Verification", href: routes.professionals.verification },
          { label: "Verified", href: routes.professionals.verified },
        ]}
      />
    </Container>
  )
}
