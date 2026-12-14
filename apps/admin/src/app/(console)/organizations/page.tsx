import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default function OrganizationsPage() {
  return (
    <SectionEntry
      title="Organizations"
      description="Navigate organization governance."
      links={[
        { label: "Pending", href: routes.organizations.pending },
        { label: "Verification", href: routes.organizations.verification },
        { label: "Verified", href: routes.organizations.verified },
      ]}
    />
  )
}
