import type { ReactNode } from "react"
import { WorkspaceSection } from "@/components/layout/workspace-section"

export default function PrescriptionsLayout({
  children,
}: {
  readonly children: ReactNode
}) {
  return <WorkspaceSection label="Prescriptions">{children}</WorkspaceSection>
}
