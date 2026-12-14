import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default function ProvidersPage() {
  return (
    <SectionEntry
      title="Providers"
      description="Manage your healthcare connections."
      links={[
        { label: "Connected providers", href: routes.providers.connected },
        { label: "Connection requests", href: routes.providers.requests },
        { label: "Connect to a provider", href: routes.providers.connect },
      ]}
    />
  )
}
