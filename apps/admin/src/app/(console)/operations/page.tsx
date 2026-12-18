import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Operations" }

export default function OperationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Operations" description="Manage operations." />
      <NavList
        label="Operations"
        links={(navigation.operations as readonly NavigationItem[])
          .slice(1)
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
      {/* Future implementation (SL-PG-ADMIN-047): <OperationsContent /> */}
    </Container>
  )
}
