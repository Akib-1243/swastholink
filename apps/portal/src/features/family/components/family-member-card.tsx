import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import type { FamilyMember } from "@swastholink/contracts"

const UserIcon = icons.users

export function FamilyMemberCard({
  member,
}: {
  readonly member: FamilyMember
}) {
  return (
    <Card className="ui-feedback">
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <UserIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="text-base leading-snug font-semibold break-words">
                {member.displayName}
              </h2>
            </CardTitle>
            <Badge variant="secondary">{member.relationshipLabel}</Badge>
            {member.isEmergencyPrimary ? (
              <Badge variant="default">Emergency contact</Badge>
            ) : member.isEmergencyContact ? (
              <Badge variant="outline">Emergency contact</Badge>
            ) : null}
          </div>
          <CardDescription className="break-words">
            {member.phone ?? member.email ?? "No contact details saved."}
          </CardDescription>
          {member.notes ? (
            <p className="rounded-xl bg-muted/40 px-3 py-2 text-sm text-foreground">
              {member.notes}
            </p>
          ) : null}
        </div>
      </CardHeader>
    </Card>
  )
}
