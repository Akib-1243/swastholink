import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Platform" }

export default function PlatformPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Platform" description="Manage platform." />
      {/* Future implementation (SL-PG-ADMIN-063): <PlatformContent /> */}
    </Container>
  )
}
