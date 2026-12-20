import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { UsersVerificationView } from "@/features/users"

export const metadata: Metadata = { title: "Verification" }

export default function UsersVerificationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Verification"}
        description={"Verification requests raised by accounts."}
      />
      <QueryProvider>
        <UsersVerificationView />
      </QueryProvider>
    </Container>
  )
}
