import type { ReactNode } from "react"
import { AdminConsoleShell } from "@/components/layout/admin-console-shell"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"

export default async function Layout({
  children,
}: {
  readonly children: ReactNode
}) {
  await requireAdminAccess("/dashboard")
  return <AdminConsoleShell>{children}</AdminConsoleShell>
}
