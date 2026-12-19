import type { ReactNode } from "react"
import { Alert, AlertDescription, AlertTitle } from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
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

function Fact({
  label,
  children,
}: {
  readonly label: string
  readonly children: ReactNode
}) {
  return (
    <div className="min-w-0 space-y-1 rounded-xl border border-border bg-muted/30 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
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
  const BackIcon = icons["arrow-left"]

  return (
    <div className="space-y-6">
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.users className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="text-xl break-words">{member.displayName}</h2>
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
          </div>
        </CardHeader>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h3 className="text-lg font-semibold">Saved details</h3>
          </CardTitle>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 sm:grid-cols-2">
            <Fact label="Relationship">{member.relationshipLabel}</Fact>
            <Fact label="Phone">{member.phone ?? "Not saved"}</Fact>
            <Fact label="Email">{member.email ?? "Not saved"}</Fact>
            <Fact label="Notes">{member.notes ?? "None"}</Fact>
            <Fact label="Added">{memberDate(member.createdAt)}</Fact>
          </dl>
        </CardContent>
      </Card>

      {member.revokedAt === null ? (
        <RevokeFamilyMemberButton memberId={member.id} />
      ) : null}

      <div>
        <Link
          className={cn(
            buttonVariants({ variant: "ghost", size: "sm" }),
            "min-h-11 sm:min-h-8"
          )}
          href={routes.family.members}
        >
          <BackIcon aria-hidden="true" />
          Back to family members
        </Link>
      </div>
    </div>
  )
}
