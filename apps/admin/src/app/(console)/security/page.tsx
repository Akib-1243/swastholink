import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Security" }

export default function SecurityPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Security" description="Manage security." />
      {/* Future implementation (SL-PG-ADMIN-084): <SecurityContent /> */}
    </Container>
  )
}
