import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { FamilyMember } from "@swastholink/contracts"

export function FamilyMemberCard({
  member,
}: {
  readonly member: FamilyMember
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{member.displayName}</h2>
          </CardTitle>
          <Badge variant="secondary">{member.relationshipLabel}</Badge>
          {member.isEmergencyPrimary ? (
            <Badge variant="default">Emergency contact</Badge>
          ) : member.isEmergencyContact ? (
            <Badge variant="outline">Emergency contact</Badge>
          ) : null}
        </div>
        <CardDescription>
          {member.phone ?? member.email ?? "No contact details saved."}
        </CardDescription>
        {member.notes ? (
          <p className="text-sm text-foreground">{member.notes}</p>
        ) : null}
      </CardHeader>
    </Card>
  )
}
