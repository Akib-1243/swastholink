import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { notFound } from "next/navigation"
import { AuditEventList } from "@/features/security"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function AuditLogsPage() {
  const session = await requireAdminAccess("/security/audit-logs")
  if (!canPlatform(session, "audit.read.scoped")) notFound()
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Audit events"
        description="Activity over the last seven days. Access to this directory is recorded."
      />
      <AuditEventList key={session.identity.userId} />
    </Container>
  )
}
