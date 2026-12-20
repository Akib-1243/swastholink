import { can, canAccessWorkspace } from "@swastholink/permissions"
import { notFound } from "next/navigation"
import type { ReactNode } from "react"
import { ProviderWorkspaceShell } from "@/components/layout/provider-workspace-shell"
import { requireAuth } from "@/lib/auth/require-auth"
import { getReturnPath } from "@/lib/auth/return-path"

export const dynamic = "force-dynamic"

const UUID_REGEX =
  /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i

export default async function Layout({
  children,
  params,
}: {
  readonly children: ReactNode
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  if (!UUID_REGEX.test(workspaceId)) {
    notFound()
  }

  const session = await requireAuth(await getReturnPath(`/w/${workspaceId}`))

  if (
    !canAccessWorkspace(session, workspaceId) ||
    !can(session, workspaceId, "provider.enter")
  ) {
    notFound()
  }

  // Capabilities of the active membership for this workspace drive the menu filter (gap G-23).
  const membership = session.memberships.find(
    (entry) =>
      entry.status === "active" && entry.workspace.workspaceId === workspaceId
  )
  const capabilities = membership?.capabilities ?? []

  return (
    <ProviderWorkspaceShell
      key={JSON.stringify([session.identity.userId, workspaceId])}
      workspaceId={workspaceId}
      capabilities={capabilities}
    >
      {children}
    </ProviderWorkspaceShell>
  )
}
