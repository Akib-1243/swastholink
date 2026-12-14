import { notFound } from "next/navigation"
import { canPlatform } from "@swastholink/permissions"
import { RestrictedDirectory } from "@/components/restricted-directory"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function Page() {
  const session = await requireAdminAccess("/security/audit-logs")
  if (!canPlatform(session, "audit.read.scoped")) notFound()
  return (
    <RestrictedDirectory
      view="audit"
      actorId={session.identity.userId}
      key={session.identity.userId}
    />
  )
}
