import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Referrals" }

export default function ClinicalReferralsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Referrals" description="Care — Referrals." />
      {/* Future implementation (SL-PG-PROVIDER-057): <ClinicalReferralsContent /> */}
    </Container>
  )
}
