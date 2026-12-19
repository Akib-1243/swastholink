import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { Container } from "@swastholink/ui/components/container"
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
      <div className="portal-workspace flex min-w-0 flex-1">
        <PatientSidebar />
        <SidebarInset className="bg-transparent">
          <Container
            size="full"
            padding="default"
            className="max-w-screen-2xl flex-1 py-6 pb-24 md:py-8 md:pb-8"
          >
            <AppBreadcrumb>{children}</AppBreadcrumb>
          </Container>
        </SidebarInset>
      </div>
      <BottomBar />
    </SidebarProvider>
  )
}
