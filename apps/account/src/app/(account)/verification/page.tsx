import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { VerificationList } from "@/features/verification"

export const metadata: Metadata = { title: "Verification" }

export default function VerificationPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Verification"
        description="Track credential and organization verification status. Reviews are performed by platform reviewers."
      />
      <VerificationList />
    </Container>
  )
}
