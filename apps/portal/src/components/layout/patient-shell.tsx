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
import type { PortalUser } from "@/config/navigation"

/**
 * The signed-in patient workspace: app bar on top, navigation on the left,
 * the page in the middle and a phone tab bar at the bottom.
 */
export function PatientShell({
  children,
  user,
}: {
  children: ReactNode
  user?: PortalUser
}) {
  return (
    <SidebarProvider
      adaptive
      className="flex-col"
      style={{ "--sidebar-top": "4rem" } as CSSProperties}
    >
      <PatientHeader user={user} />
      <div className="flex min-w-0 flex-1">
        <PatientSidebar user={user} />
        <SidebarInset className="bg-transparent">
          <Container
            size="full"
            padding="default"
            className="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 pt-6 pb-28 md:pt-8 md:pb-12"
          >
            <AppBreadcrumb>{children}</AppBreadcrumb>
          </Container>
        </SidebarInset>
      </div>
      <BottomBar />
    </SidebarProvider>
  )
}
