import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Dispatch" }

export default function ResponseDispatchPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Dispatch" description="Response — Dispatch." />
      {/* Future implementation (SL-PG-PROVIDER-153): <ResponseDispatchContent /> */}
    </Container>
  )
}
