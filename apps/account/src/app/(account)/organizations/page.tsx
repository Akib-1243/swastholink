import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OrganizationList } from "@/features/organizations"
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
    </Container>
  )
}
