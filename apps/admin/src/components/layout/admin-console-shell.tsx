import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import type { ReactNode } from "react"
import { AdminHeader } from "@/components/navigation/admin-header"
import { AdminSidebar } from "@/components/navigation/admin-sidebar"

export function AdminConsoleShell({ children }: { children: ReactNode }) {
  return (
    <SidebarProvider>
      <AdminSidebar />
      <SidebarInset>
        <AdminHeader />
        <div className="min-w-0 flex-1 p-4 md:p-6 lg:p-8">{children}</div>
      </SidebarInset>
    </SidebarProvider>
  )
}
