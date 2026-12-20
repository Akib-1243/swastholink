import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"

export const metadata: Metadata = { title: "Content" }

export default function ContentPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Content"
        description="Editorial, banners, featured providers and SEO for the public site."
      />
      <NavList
        label="Content"
        links={(navigation.content as readonly NavigationItem[])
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
