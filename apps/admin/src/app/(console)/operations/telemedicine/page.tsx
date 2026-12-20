import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { OperationsTelemedicineView } from "@/features/operations"

export const metadata: Metadata = { title: "Telemedicine" }

export default function OperationsTelemedicinePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Telemedicine"}
        description={"Telehealth sessions and their status."}
      />
      <QueryProvider>
        <OperationsTelemedicineView />
      </QueryProvider>
    </Container>
  )
}
