import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientDocumentDetail } from "@/features/documents"

export const metadata: Metadata = { title: "Document details" }

export default async function DocumentDetailPage({
  params,
}: {
  params: Promise<{ documentId: string }>
}) {
  const { documentId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Document details" />
      <PatientDocumentDetail id={documentId} />
    </Container>
  )
}
