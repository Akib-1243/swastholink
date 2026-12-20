import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Support" }

export default function SupportPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Support"
        description="Support tickets, complaints, disputes and escalations."
      />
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
    </Container>
  )
}
