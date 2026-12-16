import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Editorial" }

export default function ContentEditorialPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Editorial" description="Content — Editorial." />
      {/* Future implementation (SL-PG-ADMIN-006): <ContentEditorialContent /> */}
    </Container>
  )
}
