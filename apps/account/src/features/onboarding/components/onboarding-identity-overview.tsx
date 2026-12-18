import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import { IdentityDetails } from "@/features/identity"
import { accountPath, routes } from "@/lib/routes"

/** Shows the signed-in canonical identity before choosing a participation. */
export function OnboardingIdentityOverview() {
  return (
    <div className="w-full max-w-2xl space-y-6">
      <div className="space-y-1">
        <Badge variant="secondary">Identity</Badge>
        <h1 className="text-2xl font-semibold tracking-tight">
          Review your identity
        </h1>
        <p className="text-sm text-muted-foreground">
          SwasthoLink uses this single verified identity across every
          participation you add.
        </p>
      </div>
      <IdentityDetails />
      <div className="flex flex-wrap gap-2">
        <ButtonLink href={accountPath(routes.onboarding.accountType)}>
          Choose a participation
        </ButtonLink>
        <ButtonLink
          href={accountPath(routes.account.overview)}
          variant="outline"
        >
          Back to overview
        </ButtonLink>
      </div>
    </div>
  )
}
