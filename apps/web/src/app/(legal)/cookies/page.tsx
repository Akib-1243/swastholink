import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Cookies" }

export default function CookiesPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader title="Cookies" description="Legal — Cookies." />
      {/* Future implementation (SL-PG-WEB-006): <CookiesContent /> */}
    </Container>
  )
}
