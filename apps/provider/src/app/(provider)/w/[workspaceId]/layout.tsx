import type { ReactNode } from "react"
import { ProviderWorkspaceShell } from "@/components/layout/provider-workspace-shell"

export default async function Layout({
  children,
  params,
}: {
  children: ReactNode
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <ProviderWorkspaceShell workspaceId={workspaceId}>
      {children}
    </ProviderWorkspaceShell>
  )
}
