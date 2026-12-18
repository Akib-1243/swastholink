import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { ProfileSettings } from "@/features/profile"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Profile" }

export default function ProfilePage() {
  return (
    <Container size="md" padding="none" className="space-y-8">
      <PageHeader
        title="Profile"
        description="Manage your display name and verified login address."
      />
      <ProfileSettings />
      <section className="space-y-3" aria-labelledby="profile-more-heading">
        <h2 id="profile-more-heading" className="title-md text-ink">
          Identity and verification
        </h2>
        <NavList
          label="Identity and verification"
          variant="list"
          links={[
            {
              label: "Identity",
              description: "Review your verified identity attributes.",
              href: routes.account.identity,
              icon: "shield",
            },
            {
              label: "Verification",
              description: "Check email, phone, and credential status.",
              href: routes.account.verification,
              icon: "shield-check",
            },
          ]}
        />
      </section>
    </Container>
  )
}
