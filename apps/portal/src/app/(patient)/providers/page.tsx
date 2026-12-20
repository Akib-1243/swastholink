import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Providers" }

export default function ProvidersPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Providers"
        description="Choose which hospitals and doctors are linked to your records."
      />
      <NavList
        label="Providers"
        links={[
          {
            label: "Connected providers",
            href: routes.providers.connected,
            icon: "link",
            description: "Who can see your records today",
          },
          {
            label: "Connection requests",
            href: routes.providers.requests,
            icon: "inbox",
            description: "Requests waiting for your answer",
          },
          {
            label: "Connect to a provider",
            href: routes.providers.connect,
            icon: "plus",
            description: "Link a hospital or doctor",
          },
        ]}
      />
    </Container>
  )
}
