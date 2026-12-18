import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Support" }

export default function SupportPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Support" description="Manage support." />
      <NavList
        label="Support"
        links={(navigation.support as readonly NavigationItem[])
          .slice(1)
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
      {/* Future implementation (SL-PG-ADMIN-093): <SupportContent /> */}
    </Container>
  )
}
