import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Health" }

export default function HealthPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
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
          { label: "Conditions", href: routes.health.conditions },
          { label: "Procedures", href: routes.health.procedures },
          { label: "Immunizations", href: routes.health.immunizations },
          { label: "Care plans", href: routes.health.carePlans },
        ]}
      />
    </Container>
  )
}
