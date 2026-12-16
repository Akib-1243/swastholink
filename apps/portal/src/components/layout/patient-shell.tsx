import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import type { ReactNode } from "react"
import { PatientHeader } from "@/components/navigation/patient-header"
import { PatientSidebar } from "@/components/navigation/patient-sidebar"

export function PatientShell({ children }: { children: ReactNode }) {
  return (
    <SidebarProvider>
      <PatientSidebar />
      <SidebarInset>
        <PatientHeader />
        <div className="min-w-0 flex-1 p-4 md:p-6 lg:p-8">{children}</div>
      </SidebarInset>
    </SidebarProvider>
  )
}
