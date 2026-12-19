import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PatientConnections } from "@/features/healthcare"

export const metadata: Metadata = { title: "Connected" }

export default function ProvidersConnectedPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Connected providers"
        description="Providers you have an active or pending connection with."
      />
      <PatientConnections />
    </Container>
  )
}
