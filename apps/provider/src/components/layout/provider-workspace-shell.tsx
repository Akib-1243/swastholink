import type { ReactNode } from "react"
import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { ProviderHeader } from "@/components/navigation/provider-header"
import { ProviderSidebar } from "@/components/navigation/provider-sidebar"

export function ProviderWorkspaceShell({
  workspaceId,
  children,
}: {
  workspaceId: string
  children: ReactNode
}) {
  return (
    <SidebarProvider>
      <ProviderSidebar workspaceId={workspaceId} />
      <SidebarInset>
        <ProviderHeader workspaceId={workspaceId} />
        <main className="min-w-0 flex-1">{children}</main>
      </SidebarInset>
    </SidebarProvider>
  )
}
