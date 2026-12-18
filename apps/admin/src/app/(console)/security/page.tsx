import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Security" }

export default function SecurityPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Security" description="Manage security." />
      <NavList
        label="Security"
        variant="list"
        links={(navigation.security as readonly NavigationItem[])
          .slice(1)
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
      {/* Future implementation (SL-PG-ADMIN-084): <SecurityContent /> */}
    </Container>
  )
}
