import type { ReactNode } from "react"
import { AdminConsoleShell } from "@/components/layout/admin-console-shell"
import { requireAdminAccess } from "@/lib/auth/require-auth"
import { getReturnPath } from "@/lib/auth/return-path"
import { routes } from "@/lib/routes"

export const dynamic = "force-dynamic"

export default async function Layout({
  children,
}: {
  readonly children: ReactNode
}) {
  const session = await requireAdminAccess(
    await getReturnPath(routes.dashboard)
  )
  return (
    <AdminConsoleShell capabilities={session.capabilities}>
      {children}
    </AdminConsoleShell>
  )
}
