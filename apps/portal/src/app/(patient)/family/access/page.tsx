import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Access" }

export default function FamilyAccessPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Access" description="Family — Access." />
      {/* Future implementation (SL-PG-PORTAL-023): <FamilyAccessContent /> */}
    </Container>
  )
}
