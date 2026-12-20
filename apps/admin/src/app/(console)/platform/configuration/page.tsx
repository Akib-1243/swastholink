import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { PlatformConfigurationView } from "@/features/platform-management"

export const metadata: Metadata = { title: "Configuration" }

export default function PlatformConfigurationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Configuration"}
        description={"Platform settings and their effective values."}
      />
      <QueryProvider>
        <PlatformConfigurationView />
      </QueryProvider>
    </Container>
  )
}
