import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Backup Codes" }

export default function SecurityBackupCodesPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Backup Codes" description="Security — Backup Codes." />
      {/* Future implementation (SL-PG-ACCOUNT-029): <SecurityBackupCodesContent /> */}
    </Container>
  )
}
