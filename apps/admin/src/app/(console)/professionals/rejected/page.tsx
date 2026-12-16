import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Rejected" }

export default function ProfessionalsRejectedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Rejected" description="Professionals — Rejected." />
      {/* Future implementation (SL-PG-ADMIN-074): <ProfessionalsRejectedContent /> */}
    </Container>
  )
}
