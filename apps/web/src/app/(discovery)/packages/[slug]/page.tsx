import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Packages detail" }

export default function PackageDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Packages detail"
        description="Discovery — Packages detail."
      />
      {/* Future implementation (SL-PG-WEB-017): <PackageDetailContent /> */}
    </Container>
  )
}
