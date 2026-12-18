import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Healthcare" }

export default function HealthcarePage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Healthcare"
        description="Explore healthcare resources."
      />
      <NavList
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
