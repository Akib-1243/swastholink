import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tests" }

export default function TestsPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Tests" description="Discovery — Tests." />
      {/* Future implementation (SL-PG-WEB-029): <TestsContent /> */}
    </Container>
  )
}
