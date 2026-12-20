import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SupportComplaintsView } from "@/features/support"

export const metadata: Metadata = { title: "Complaints" }

export default function SupportComplaintsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Complaints"}
        description={"Complaints raised against the platform and its services."}
      />
      <QueryProvider>
        <SupportComplaintsView />
      </QueryProvider>
    </Container>
  )
}
