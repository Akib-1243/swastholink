import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default function HealthPage() {
  return (
    <SectionEntry
      title="Health"
      description="Explore your personal health information."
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
  )
}
