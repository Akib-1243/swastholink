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
        description="Find doctors, hospitals, tests and packages near you."
      />
      <NavList
        label="Healthcare"
        links={[
          {
            label: "Doctors",
            href: routes.healthcare.professionals,
            icon: "stethoscope",
            description: "Find a doctor and book",
          },
          {
            label: "Hospitals and clinics",
            href: routes.healthcare.organizations,
            icon: "hospital",
            description: "Places that give care",
          },
          {
            label: "Specialties",
            href: routes.healthcare.specialties,
            icon: "heart",
            description: "Browse by kind of care",
          },
          {
            label: "Services",
            href: routes.healthcare.services,
            icon: "clipboard",
            description: "Consultations and treatments",
          },
          {
            label: "Tests",
            href: routes.healthcare.tests,
            icon: "flask",
            description: "Lab tests and their preparation",
          },
          {
            label: "Health packages",
            href: routes.healthcare.packages,
            icon: "package",
            description: "Check-ups bundled at one price",
          },
          {
            label: "Telemedicine",
            href: routes.healthcare.telemedicine,
            icon: "video",
            description: "See a doctor by video",
          },
        ]}
      />
    </Container>
  )
}
