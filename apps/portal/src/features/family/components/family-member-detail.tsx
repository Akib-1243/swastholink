import { Alert, AlertDescription, AlertTitle } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getFamilyMember } from "../api/get-family-member"
import { RevokeFamilyMemberButton } from "./revoke-family-member-button"

function memberDate(value: string | null): string {
  if (!value) return "Not available"
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return "Not available"
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}

export async function FamilyMemberDetail({
  memberId,
}: {
  readonly memberId: string
}) {
  const outcome = await getFamilyMember(memberId)

  if (outcome.status === "not_found") {
    return (
      <EmptyState
        icon="users"
        title="Family member not found"
        description="This family member is not in your active family list."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.family.members}
          >
            Back to family members
          </Link>
        }
      />
    )
  }

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This family member could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.family.member(memberId)}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const member = outcome.result

  return (
    <div className="space-y-6">
      <Card size="sm">
        <CardHeader>
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-xl">{member.displayName}</h2>
            </CardTitle>
            <Badge variant="secondary">{member.relationshipLabel}</Badge>
            {member.isEmergencyPrimary ? (
              <Badge>Emergency contact</Badge>
            ) : member.isEmergencyContact ? (
              <Badge variant="outline">Emergency contact</Badge>
            ) : null}
          </div>
          <CardDescription>
            {member.phone ?? member.email ?? "No contact details saved."}
          </CardDescription>
        </CardHeader>
      </Card>

      <dl className="grid grid-cols-[minmax(0,auto)_minmax(0,1fr)] gap-x-4 gap-y-2 text-sm">
        <dt className="text-muted-foreground">Relationship</dt>
        <dd>{member.relationshipLabel}</dd>
        <dt className="text-muted-foreground">Phone</dt>
        <dd className="break-words">{member.phone ?? "Not saved"}</dd>
        <dt className="text-muted-foreground">Email</dt>
        <dd className="break-words">{member.email ?? "Not saved"}</dd>
        <dt className="text-muted-foreground">Notes</dt>
        <dd className="break-words">{member.notes ?? "None"}</dd>
        <dt className="text-muted-foreground">Added</dt>
        <dd>{memberDate(member.createdAt)}</dd>
      </dl>

      {member.revokedAt === null ? (
        <RevokeFamilyMemberButton memberId={member.id} />
      ) : null}

      <div>
        <Link
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11 sm:min-h-8"
          )}
          href={routes.family.members}
        >
          Back to family members
        </Link>
      </div>
    </div>
  )
}
