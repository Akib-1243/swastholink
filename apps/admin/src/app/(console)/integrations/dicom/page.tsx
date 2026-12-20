import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsDicomView } from "@/features/interoperability"

export const metadata: Metadata = { title: "DICOM" }

export default function IntegrationsDicomPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"DICOM"}
        description={"DICOM imaging endpoints connected to the platform."}
      />
      <QueryProvider>
        <IntegrationsDicomView />
      </QueryProvider>
    </Container>
  )
}
