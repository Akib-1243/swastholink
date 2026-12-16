import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Verification" }

export default function UsersVerificationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Verification" description="Identity — Verification." />
      {/* Future implementation (SL-PG-ADMIN-103): <UsersVerificationContent /> */}
    </Container>
  )
}
