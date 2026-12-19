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
          <div className="relative isolate mx-auto w-full max-w-320 min-w-0 flex-1 px-4 py-6 md:px-6 lg:px-8">
            <div
              aria-hidden="true"
              className="pointer-events-none absolute -top-40 left-1/2 -z-10 size-[34rem] -translate-x-1/2 rounded-full bg-primary/5 blur-3xl"
            />
            <AppBreadcrumb>{children}</AppBreadcrumb>
          </div>
        </SidebarInset>
      </div>
    </SidebarProvider>
  )
}
