import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ProviderSettingsOverview } from "@/features/settings"

export const metadata: Metadata = { title: "Settings" }

export default function SettingsPage() {
  return (
    <>
      <PageHeader
        title="Settings"
        description="Provider-wide settings: workspaces and the notifications you receive."
      />
      <ProviderSettingsOverview />
    </>
  )
}
