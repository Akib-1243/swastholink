import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Providers" }

export default function ProvidersPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Providers"
        description="Manage your healthcare connections."
      />
      <SectionLinks
        label="Providers"
        links={[
          { label: "Connected providers", href: routes.providers.connected },
          { label: "Connection requests", href: routes.providers.requests },
          { label: "Connect to a provider", href: routes.providers.connect },
        ]}
      />
    </Container>
  )
}
