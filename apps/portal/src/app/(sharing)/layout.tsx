import type { ReactNode } from "react"
import { SharedRecordShell } from "@/components/layout/shared-record-shell"

export default function Layout({ children }: { children: ReactNode }) {
  return <SharedRecordShell>{children}</SharedRecordShell>
}
