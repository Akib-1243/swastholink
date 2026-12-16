import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Identities" }

export default function UsersIdentitiesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Identities" description="Identity — Identities." />
      {/* Future implementation (SL-PG-ADMIN-101): <UsersIdentitiesContent /> */}
    </Container>
  )
}
