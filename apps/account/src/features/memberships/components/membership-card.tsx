import type { AccountMembershipItem } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { InviteMemberForm } from "./invite-member-form"

export function MembershipCard({
  membership,
}: {
  readonly membership: AccountMembershipItem
}) {
  const canInvite =
    Boolean(membership.organizationId) &&
    membership.status === "active" &&
    membership.roles.includes("workspace_owner")

  return (
    <Card className="rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transition-none">
      <CardHeader className="flex flex-row items-center justify-between gap-2">
        <div>
          <CardTitle className="text-base">
            {membership.workspaceName || membership.workspaceId}
          </CardTitle>
          <CardDescription className="font-mono text-xs">
            {membership.workspaceId}
          </CardDescription>
        </div>
        <div className="flex flex-wrap gap-1.5">
          {membership.roles.map((role) => (
            <Badge key={role} variant="outline">
              {role}
            </Badge>
          ))}
          <Badge variant="secondary" className="capitalize">
            {membership.status}
          </Badge>
        </div>
      </CardHeader>
      {canInvite ? (
        <CardContent>
          <details>
            <summary className="cursor-pointer text-sm font-medium">
              Invite a workspace member
            </summary>
            <div className="mt-4 max-w-md">
              <InviteMemberForm workspaceId={membership.workspaceId} />
            </div>
          </details>
        </CardContent>
      ) : null}
    </Card>
  )
}
