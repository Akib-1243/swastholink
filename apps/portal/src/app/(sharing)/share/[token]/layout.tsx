import type { ReactNode } from "react"
import { SharedRecordShell } from "@/components/layout/shared-record-shell"

/**
 * The shell applies only to the token view. A recipient sees a minimal page
 * without patient chrome; the share index stays in the signed-in patient area.
 */
export default function Layout({ children }: { children: ReactNode }) {
  return <SharedRecordShell>{children}</SharedRecordShell>
}
