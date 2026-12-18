import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import type { CSSProperties, ReactNode } from "react"
import { BottomBar } from "@/components/layout/bottom-bar"
import { AppBreadcrumb } from "@/components/navigation/app-breadcrumb"
import { PatientHeader } from "@/components/navigation/patient-header"
import { PatientSidebar } from "@/components/navigation/patient-sidebar"

export function PatientShell({ children }: { children: ReactNode }) {
  return (
    <SidebarProvider
      adaptive
      className="flex-col"
      style={{ "--sidebar-top": "4rem" } as CSSProperties}
    >
      <PatientHeader />
      <div className="flex min-w-0 flex-1">
        <PatientSidebar />
        <SidebarInset>
          <div className="mx-auto w-full max-w-240 min-w-0 flex-1 px-4 py-6 pb-24 md:px-6 md:pb-6 lg:px-8">
            <AppBreadcrumb>{children}</AppBreadcrumb>
          </div>
        </SidebarInset>
      </div>
      <BottomBar />
    </SidebarProvider>
  )
}
