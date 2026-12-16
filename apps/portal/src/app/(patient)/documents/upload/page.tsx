import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DocumentUpload } from "@/features/documents"

export const metadata: Metadata = { title: "Upload" }

export default function DocumentsUploadPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Upload a document" />
      <DocumentUpload />
    </Container>
  )
}
