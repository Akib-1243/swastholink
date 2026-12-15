import type { AccountIdentity } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

export function IdentityDetailsCard({
  identity,
}: {
  readonly identity: AccountIdentity
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">{identity.name}</CardTitle>
      </CardHeader>
      <CardContent className="grid gap-3 text-sm sm:grid-cols-2">
        <div>
          <p className="text-xs text-muted-foreground">Canonical ID</p>
          <p className="font-mono">{identity.id}</p>
        </div>
        <div>
          <p className="text-xs text-muted-foreground">Email</p>
          <p>{identity.email}</p>
        </div>
        <div>
          <p className="text-xs text-muted-foreground">Account status</p>
          <Badge variant="secondary" className="mt-1 capitalize">
            {identity.status}
          </Badge>
        </div>
        <div>
          <p className="text-xs text-muted-foreground">Email verification</p>
          <Badge
            variant={identity.emailVerified ? "default" : "outline"}
            className="mt-1"
          >
            {identity.emailVerified ? "Verified" : "Pending verification"}
          </Badge>
        </div>
      </CardContent>
    </Card>
  )
}
