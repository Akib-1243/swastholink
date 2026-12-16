import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Packages" }

export default function PackagesPage() {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Packages" description="Discovery — Packages." />
      {/* Future implementation (SL-PG-WEB-016): <PackagesContent /> */}
    </Container>
  )
}
