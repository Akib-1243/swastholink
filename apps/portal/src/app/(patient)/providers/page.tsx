import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default function ProvidersPage() {
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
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
