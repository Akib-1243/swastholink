import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { OrganizationList } from "@/features/organizations"
import { routes as appRoutes } from "@/config/routes"
import { accountPath, routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Organizations" }

export default function OrganizationsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations"
        description="Healthcare organizations where you hold an active workspace membership."
        actions={
          <ButtonLink
            href={accountPath(routes.onboarding.organization)}
            size="sm"
          >
            Register organization
          </ButtonLink>
        }
      />
      <OrganizationList />
      <section className="space-y-3" aria-labelledby="org-access-heading">
        <h2 id="org-access-heading" className="title-md text-ink">
          Participation and access
        </h2>
        <NavList
          label="Participation and access"
          variant="list"
          links={[
            {
              label: "Participation",
              description: "Patient, professional, and organization roles.",
              href: appRoutes.account.participation,
              icon: "stethoscope",
            },
            {
              label: "Memberships",
              description: "Workspaces where you are an active member.",
              href: appRoutes.account.memberships,
              icon: "users",
            },
            {
              label: "Invitations",
              description: "Pending workspace invitations.",
              href: appRoutes.account.invitations,
              icon: "mail",
            },
            {
              label: "Access",
              description: "Review permissions granted to your account.",
              href: appRoutes.account.access,
              icon: "key",
            },
            {
              label: "Connected apps",
              description:
                "Manage external applications linked to your account.",
              href: appRoutes.account.connectedApps,
              icon: "plug",
            },
          ]}
        />
      </section>
    </Container>
  )
}
