import type { AccountOrganization } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

export function OrganizationCard({
  organization,
}: {
  readonly organization: AccountOrganization
}) {
  return (
    <Card>
      <CardHeader className="flex flex-row items-start justify-between gap-2">
        <div>
          <CardTitle className="text-base">{organization.name}</CardTitle>
          <CardDescription>{organization.slug}</CardDescription>
        </div>
        <Badge variant="secondary" className="capitalize">
          {organization.status}
        </Badge>
      </CardHeader>
    </Card>
  )
}
