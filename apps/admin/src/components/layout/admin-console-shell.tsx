import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import type { CSSProperties, ReactNode } from "react"
import { AdminHeader } from "@/components/navigation/admin-header"
import { AdminSidebar } from "@/components/navigation/admin-sidebar"
import { AppBreadcrumb } from "@/components/navigation/app-breadcrumb"

export function AdminConsoleShell({ children }: { children: ReactNode }) {
  return (
    <SidebarProvider
      adaptive
      className="flex-col"
      style={{ "--sidebar-top": "4rem" } as CSSProperties}
    >
      <AdminHeader />
      <div className="flex min-w-0 flex-1">
        <AdminSidebar />
        <SidebarInset>
          <div className="mx-auto w-full max-w-320 min-w-0 flex-1 px-4 py-6 md:px-6 lg:px-8">
            <AppBreadcrumb>{children}</AppBreadcrumb>
          </div>
        </SidebarInset>
      </div>
    </SidebarProvider>
  )
}
