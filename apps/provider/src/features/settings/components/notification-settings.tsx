import { Switch } from "@swastholink/ui/components/switch"
import { SettingRow } from "./setting-row"

const notifications = [
  {
    title: "Email notifications",
    description: "Receive workspace updates by email.",
  },
  {
    title: "Appointment activity",
    description: "Appointment requests and schedule changes.",
  },
  {
    title: "Security alerts",
    description: "Important security events on your account.",
  },
  {
    title: "Product announcements",
    description: "Occasional news about new features.",
  },
] as const

export function NotificationSettings() {
  return notifications.map(({ title, description }) => (
    <SettingRow key={title} title={title} description={description}>
      <Switch aria-label={title} />
    </SettingRow>
  ))
}
