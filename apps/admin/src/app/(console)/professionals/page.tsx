import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Professionals" }

export default function ProfessionalsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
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
