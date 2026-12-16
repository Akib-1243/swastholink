import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { AuditEventList } from "@/features/security"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Audit events" }

export default async function AuditLogsPage() {
  const session = await requireAdminAccess("/security/audit-logs")
  if (!canPlatform(session, "audit.read.scoped")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Audit events"
        description="Activity over the last seven days. Access to this directory is recorded."
      />
      <AuditEventList key={session.identity.userId} />
    </Container>
  )
}
