import type { ReactNode } from "react"
import { PatientShell } from "@/components/layout/patient-shell"

export default function Layout({ children }: { children: ReactNode }) {
  return <PatientShell>{children}</PatientShell>
}
