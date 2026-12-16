import { Button } from "@swastholink/ui/components/button"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"
import { AppearanceSettings } from "./appearance-settings"
import { NotificationSettings } from "./notification-settings"
import { RegionSettings } from "./region-settings"
import { SecuritySettings } from "./security-settings"

export function WorkspaceSettings() {
  return (
    <SectionCard title="Preferences">
      <PanelTabs
        panels={[
          { label: "Notifications", content: <NotificationSettings /> },
          { label: "Appearance", content: <AppearanceSettings /> },
          { label: "Account and security", content: <SecuritySettings /> },
          { label: "Language and region", content: <RegionSettings /> },
        ]}
      />
      <Button disabled className="self-start">
        Save preferences
      </Button>
    </SectionCard>
  )
}
