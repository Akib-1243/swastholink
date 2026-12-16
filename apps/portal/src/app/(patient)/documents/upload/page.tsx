import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Upload" }

export default function DocumentsUploadPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Upload" description="Records — Upload." />
      {/* Future implementation (SL-PG-PORTAL-019): <DocumentsUploadContent /> */}
    </Container>
  )
}
