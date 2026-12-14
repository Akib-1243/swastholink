import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default function HealthcarePage() {
  return (
    <SectionEntry
      title="Healthcare"
      description="Explore healthcare resources."
      links={[
        { label: "Professionals", href: routes.healthcare.professionals },
        { label: "Organizations", href: routes.healthcare.organizations },
        { label: "Specialties", href: routes.healthcare.specialties },
        { label: "Services", href: routes.healthcare.services },
        { label: "Tests", href: routes.healthcare.tests },
        { label: "Packages", href: routes.healthcare.packages },
      ]}
    />
  )
}
