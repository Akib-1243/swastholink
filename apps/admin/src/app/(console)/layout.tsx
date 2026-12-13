import type { ReactNode } from "react"
import { AdminConsoleShell } from "@/components/layout/admin-console-shell"

export default function Layout({ children }: { children: ReactNode }) {
  return <AdminConsoleShell>{children}</AdminConsoleShell>
}
