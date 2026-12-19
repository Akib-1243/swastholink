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
    <Card className="ui-feedback rounded-3xl transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10">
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
