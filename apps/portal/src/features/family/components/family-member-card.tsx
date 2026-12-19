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
    <Card
      size="sm"
      className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <UserIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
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
            <p className="rounded-lg bg-muted/40 p-3 text-sm text-foreground">
              {member.notes}
            </p>
          ) : null}
        </div>
      </CardHeader>
    </Card>
  )
}
