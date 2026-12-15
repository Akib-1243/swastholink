import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { IdentityDetails } from "@/features/identity"
import { accountPath, routes } from "@/lib/routes"

export default function IdentityPage() {
  return (
    <Container padding="none" className="max-w-3xl space-y-6">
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
