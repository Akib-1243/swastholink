import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Family" }

export default async function FamilyPage() {
  await requireAuth(routes.family.index)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Family"
        description="Keep the people we may contact, and the people who may act for you, up to date."
      />
      <NavList
        label="Family"
        links={[
          {
            label: "Family members",
            href: routes.family.members,
            icon: "users",
            description:
              "The people a clinician may contact for you, and how to reach them.",
          },
          {
            label: "Family access",
            href: routes.family.access,
            icon: "key",
            description:
              "Who may manage your health information on your behalf.",
          },
        ]}
      />
    </Container>
  )
}
