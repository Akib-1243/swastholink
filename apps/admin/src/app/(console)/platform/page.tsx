import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Platform" }

export default function PlatformPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Platform" description="Manage platform." />
      <NavList
        label="Platform"
        links={(navigation.platform as readonly NavigationItem[])
          .slice(1)
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
      {/* Future implementation (SL-PG-ADMIN-063): <PlatformContent /> */}
    </Container>
  )
}
