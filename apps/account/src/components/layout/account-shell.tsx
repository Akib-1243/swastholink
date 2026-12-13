import type { ReactNode } from "react"
import {
  SidebarInset,
  SidebarProvider,
} from "@swastholink/ui/components/sidebar"
import { AccountHeader } from "@/components/navigation/account-header"
import { AccountSidebar } from "@/components/navigation/account-sidebar"

export function AccountShell({ children }: { children: ReactNode }) {
  return (
    <SidebarProvider>
      <AccountSidebar />
      <SidebarInset>
        <AccountHeader />
        <main className="min-w-0 flex-1">{children}</main>
      </SidebarInset>
    </SidebarProvider>
  )
}
