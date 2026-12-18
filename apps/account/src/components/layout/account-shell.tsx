import type { CSSProperties, ReactNode } from "react"
import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { AccountHeader } from "@/components/navigation/account-header"
import { AccountSidebar } from "@/components/navigation/account-sidebar"
import { AppBreadcrumb } from "@/components/navigation/app-breadcrumb"
import type { AccountUser } from "@/config/navigation"

export function AccountShell({
  children,
  user,
}: {
  readonly children: ReactNode
  readonly user?: AccountUser
}) {
  return (
    <SidebarProvider
      adaptive
      className="flex-col"
      style={{ "--sidebar-top": "4rem" } as CSSProperties}
    >
      <AccountHeader user={user} />
      <div className="flex min-w-0 flex-1">
        <AccountSidebar user={user} />
        <SidebarInset>
          <div className="mx-auto w-full max-w-240 min-w-0 flex-1 px-4 py-6 md:px-6 lg:px-8">
            <AppBreadcrumb>{children}</AppBreadcrumb>
          </div>
        </SidebarInset>
      </div>
    </SidebarProvider>
  )
}
