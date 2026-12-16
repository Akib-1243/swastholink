import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { IdentityDetails } from "@/features/identity"
import { accountPath, routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Identity" }

export default function IdentityPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Identity"
        description="Your canonical SwasthoLink identity record."
        actions={
          <ButtonLink
            href={accountPath(routes.account.profile)}
            size="sm"
            variant="outline"
          >
            Edit profile
          </ButtonLink>
        }
      />
      <IdentityDetails />
    </Container>
  )
}
