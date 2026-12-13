import type { ReactNode } from "react"
import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { PatientHeader } from "@/components/navigation/patient-header"
import { PatientSidebar } from "@/components/navigation/patient-sidebar"

export function PatientShell({ children }: { children: ReactNode }) {
  return (
    <SidebarProvider>
      <PatientSidebar />
      <SidebarInset>
        <PatientHeader />
        <main className="min-w-0 flex-1">{children}</main>
      </SidebarInset>
    </SidebarProvider>
  )
}
