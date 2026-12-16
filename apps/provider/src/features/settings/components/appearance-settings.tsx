import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { SettingRow } from "./setting-row"

export function AppearanceSettings() {
  return (
    <>
      <SettingRow
        title="Color theme"
        description="Light, dark, or the same as your device. Saved in this browser."
      >
        <ThemeToggle />
      </SettingRow>
      <SettingRow
        title="Interface density"
        description="The spacing between items on a screen."
      >
        Standard
      </SettingRow>
    </>
  )
}
