import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Settings" }

const settingsTitles = new Set([
  "Profile",
  "Notifications",
  "Privacy & Consent",
  "Access Grants",
  "Support",
])

const settingsLinks = (navigation.account as readonly NavigationItem[])
  .filter((item) => settingsTitles.has(item.title))
  .map((item) => ({
    label: item.title,
    href: item.href,
    icon: item.icon,
  }))

export default function SettingsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Settings"
        description="Account, privacy, notifications, and support."
      />
      <NavList label="Settings" variant="list" links={settingsLinks} />
      {/* Future implementation (SL-PG-PORTAL-084): <SettingsContent /> */}
    </Container>
  )
}
