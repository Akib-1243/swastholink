import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Providers" }

export default function ProvidersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Providers"
        description="Healthcare providers, their verification and directory records."
      />
      <NavList
        label="Providers"
        links={(navigation.providers as readonly NavigationItem[])
          .slice(1)
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
    </Container>
  )
}
