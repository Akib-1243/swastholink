import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default function HealthPage() {
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
      <PageHeader
        title="Health"
        description="Explore your personal health information."
      />
      <SectionLinks
        label="Health"
        links={[
          { label: "Health overview", href: routes.health.overview },
          { label: "Timeline", href: routes.health.timeline },
          { label: "Health graph", href: routes.health.graph },
          { label: "Health passport", href: routes.health.passport },
          { label: "Medical records", href: routes.health.records },
          { label: "Prescriptions", href: routes.health.prescriptions },
          { label: "Lab reports", href: routes.health.labReports },
          { label: "Vitals", href: routes.health.vitals },
          { label: "Allergies", href: routes.health.allergies },
          { label: "Diagnoses", href: routes.health.diagnoses },
        ]}
      />
    </Container>
  )
}
