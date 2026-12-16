import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Applications" }

export default function PlatformApplicationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Applications" description="Platform — Applications." />
      {/* Future implementation (SL-PG-ADMIN-064): <PlatformApplicationsContent /> */}
    </Container>
  )
}
