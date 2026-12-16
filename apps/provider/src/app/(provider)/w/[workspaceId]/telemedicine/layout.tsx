import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"

export default function TelemedicineLayout({
  children,
}: {
  readonly children: ReactNode
}) {
  return <WorkspaceSection label="Telemedicine">{children}</WorkspaceSection>
}
