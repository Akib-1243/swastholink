import type { ReactNode } from "react"
import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { AccountHeader } from "@/components/navigation/account-header"
import { AccountSidebar } from "@/components/navigation/account-sidebar"
import type { AccountUser } from "@/config/navigation"

export function AccountShell({
  children,
  user,
}: {
  readonly children: ReactNode
  readonly user?: AccountUser
}) {
  return (
    <SidebarProvider>
      <AccountSidebar user={user} />
      <SidebarInset>
        <AccountHeader user={user} />
        <main className="min-w-0 flex-1 p-4 md:p-6 lg:p-8">{children}</main>
      </SidebarInset>
    </SidebarProvider>
  )
}
