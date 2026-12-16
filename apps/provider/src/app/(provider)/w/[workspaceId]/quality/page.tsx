import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Quality" }

export default function QualityPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Quality" description="Provider — Quality." />
      {/* Future implementation (SL-PG-PROVIDER-145): <QualityContent /> */}
    </Container>
  )
}
