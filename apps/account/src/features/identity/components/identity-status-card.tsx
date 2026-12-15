import type { AccountIdentity } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { accountPath, routes } from "@/lib/routes"

export function IdentityStatusCard({
  identity,
}: {
  readonly identity: AccountIdentity
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Identity & Status</CardTitle>
        <CardDescription>{identity.email}</CardDescription>
      </CardHeader>
      <CardContent className="flex flex-wrap items-center gap-2">
        <Badge variant="secondary" className="capitalize">
          {identity.status}
        </Badge>
        <Badge variant={identity.emailVerified ? "default" : "outline"}>
          {identity.emailVerified ? "Email verified" : "Email unverified"}
        </Badge>
        <div className="mt-4 flex w-full gap-2">
          <ButtonLink
            href={accountPath(routes.account.profile)}
            size="sm"
            variant="outline"
          >
            Edit profile
          </ButtonLink>
          <ButtonLink
            href={accountPath(routes.security.sessions)}
            size="sm"
            variant="ghost"
          >
            Active sessions
          </ButtonLink>
        </div>
      </CardContent>
    </Card>
  )
}
