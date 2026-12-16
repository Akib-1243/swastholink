import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Reviews" }

export default function ReviewsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Reviews" description="Access — Reviews." />
      {/* Future implementation (SL-PG-PROVIDER-164): <ReviewsContent /> */}
    </Container>
  )
}
