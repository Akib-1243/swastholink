import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Verify Otp" }

export default function VerifyOtpPage() {
  return (
    <Container size="sm" padding="none" className="space-y-6">
      <PageHeader
        title="Verify Otp"
        description="Authentication — Verify Otp."
      />
      {/* Future implementation (SL-PG-ACCOUNT-037): <VerifyOtpContent /> */}
    </Container>
  )
}
