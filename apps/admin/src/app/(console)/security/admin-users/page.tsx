import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Admin Users" }

export default function SecurityAdminUsersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Admin Users" description="Security — Admin Users." />
      {/* Future implementation (SL-PG-ADMIN-085): <SecurityAdminUsersContent /> */}
    </Container>
  )
}
