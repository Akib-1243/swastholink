import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { PrivacyView } from "@/features/privacy"

export const metadata: Metadata = { title: "Privacy" }

export default function PrivacyPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Privacy"}
        description={
          "Data subject requests and privacy operations across the platform."
        }
      />
      <QueryProvider>
        <PrivacyView />
      </QueryProvider>
    </Container>
  )
}
