import type { CSSProperties, ReactNode } from "react"
import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { AppBreadcrumb } from "@/components/navigation/app-breadcrumb"
import { ProviderHeader } from "@/components/navigation/provider-header"
import { ProviderSidebar } from "@/components/navigation/provider-sidebar"

export function ProviderWorkspaceShell({
  workspaceId,
  capabilities,
  children,
}: {
  workspaceId: string
  /** The active membership's workspace capabilities; the menus show only what they allow (gap G-23). */
  capabilities: readonly string[]
  children: ReactNode
}) {
  return (
    <SidebarProvider
      adaptive
      className="flex-col"
      style={{ "--sidebar-top": "4rem" } as CSSProperties}
    >
      <ProviderHeader workspaceId={workspaceId} capabilities={capabilities} />
      <div className="flex min-w-0 flex-1">
        <ProviderSidebar
          workspaceId={workspaceId}
          capabilities={capabilities}
        />
        <SidebarInset>
          <div className="mx-auto w-full max-w-320 min-w-0 flex-1 px-4 py-6 md:px-6 lg:px-8">
            <AppBreadcrumb
              workspaceId={workspaceId}
              capabilities={capabilities}
            >
              {children}
            </AppBreadcrumb>
          </div>
        </SidebarInset>
      </div>
    </SidebarProvider>
  )
}
