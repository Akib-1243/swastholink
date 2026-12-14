import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default function ProfessionalsPage() {
  return (
    <SectionEntry
      title="Professionals"
      description="Navigate professional governance."
      links={[
        { label: "Pending", href: routes.professionals.pending },
        { label: "Verification", href: routes.professionals.verification },
        { label: "Verified", href: routes.professionals.verified },
      ]}
    />
  )
}
