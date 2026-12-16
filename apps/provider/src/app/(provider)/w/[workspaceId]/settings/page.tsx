import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { WorkspaceSettings } from "@/features/settings"

export const metadata: Metadata = { title: "Settings" }

export default function SettingsPage() {
  return (
    <WorkspaceSection label="Settings">
      <PageHeader
        title="Settings"
        description="Your preferences in this workspace."
      />
      <WorkspaceSettings />
    </WorkspaceSection>
  )
}
