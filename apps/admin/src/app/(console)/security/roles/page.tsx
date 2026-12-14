import { notFound } from "next/navigation"
import { canPlatform } from "@swastholink/permissions"
import { RestrictedDirectory } from "@/components/restricted-directory"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function Page() {
  const session = await requireAdminAccess("/security/roles")
  if (!canPlatform(session, "role.manage")) notFound()
  return (
    <RestrictedDirectory
      view="roles"
      actorId={session.identity.userId}
      key={session.identity.userId}
    />
  )
}
