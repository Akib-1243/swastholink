import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SecurityLoginActivityView } from "@/features/security"

export const metadata: Metadata = { title: "Login Activity" }

export default function SecurityLoginActivityPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Login Activity"}
        description={"Recent sign-in activity across accounts."}
      />
      <QueryProvider>
        <SecurityLoginActivityView />
      </QueryProvider>
    </Container>
  )
}
