import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Prehospital" }

export default function ResponsePrehospitalPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Prehospital" description="Response — Prehospital." />
      {/* Future implementation (SL-PG-PROVIDER-158): <ResponsePrehospitalContent /> */}
    </Container>
  )
}
