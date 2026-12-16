import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Wards" }

export default function WardsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Wards" description="Provider — Wards." />
      {/* Future implementation (SL-PG-PROVIDER-187): <WardsContent /> */}
    </Container>
  )
}
