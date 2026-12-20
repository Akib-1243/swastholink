"use client"

import type { WorkspaceInvitation } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState } from "react"
import { useReceivedInvitations } from "../hooks/use-received-invitations"

const STATUS_VARIANT: Record<
  WorkspaceInvitation["status"],
  "default" | "success" | "outline" | "warning"
> = {
  open: "default",
  accepted: "success",
  revoked: "outline",
  expired: "warning",
}

function formatTimestamp(value: string | null): string {
  if (!value) return "Not recorded"
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return `${date.toISOString().slice(0, 16).replace("T", " ")} UTC`
}

/** Invitations addressed to the signed-in account. */
export function InvitationList() {
  const [page, setPage] = useState(1)
  const { data, isPending, isError, isFetching, refetch } =
    useReceivedInvitations(page)

  if (isPending) return <Skeleton className="h-52 w-full" />
  if (isError) {
    return (
      <ErrorState
        description="Could not load your workspace invitations."
        onRetry={() => void refetch()}
      />
    )
  }

  const invitations = data.data
  const totalPages = Math.max(1, Math.ceil(data.meta.total / data.meta.perPage))

  return (
    <div className="space-y-4">
      <StatusBanner
        tone="info"
        title="Accepting an invitation"
        description="Open the invitation link from your email while signed in to this account. Invitations cannot be accepted from this list."
      />
      {invitations.length === 0 ? (
        <EmptyCard message="You have no workspace invitations." />
      ) : (
        <MotionList as="div" className="space-y-3">
          {invitations.map((invitation) => (
            <MotionItem key={invitation.id} as="div">
              <Card>
                <CardHeader className="flex flex-row items-start justify-between gap-2">
                  <div>
                    <CardTitle className="text-base">
                      Workspace invitation
                    </CardTitle>
                    <CardDescription>
                      Invited by{" "}
                      {invitation.invitedBy ?? "an organization administrator"}
                    </CardDescription>
                  </div>
                  <Badge
                    variant={STATUS_VARIANT[invitation.status]}
                    className="capitalize"
                  >
                    {invitation.status}
                  </Badge>
                </CardHeader>
                <CardContent className="grid gap-3 text-sm sm:grid-cols-2">
                  <div className="min-w-0">
                    <p className="text-xs text-muted-foreground">
                      Workspace ID
                    </p>
                    <p className="font-mono text-xs break-all">
                      {invitation.workspaceId}
                    </p>
                  </div>
                  <div>
                    <p className="text-xs text-muted-foreground">Created</p>
                    <p>{formatTimestamp(invitation.createdAt)}</p>
                  </div>
                  <div>
                    <p className="text-xs text-muted-foreground">Expires</p>
                    <p>{formatTimestamp(invitation.expiresAt)}</p>
                  </div>
                  {invitation.acceptedAt ? (
                    <div>
                      <p className="text-xs text-muted-foreground">Accepted</p>
                      <p>{formatTimestamp(invitation.acceptedAt)}</p>
                    </div>
                  ) : null}
                  {invitation.revokedAt ? (
                    <div>
                      <p className="text-xs text-muted-foreground">Revoked</p>
                      <p>{formatTimestamp(invitation.revokedAt)}</p>
                    </div>
                  ) : null}
                </CardContent>
              </Card>
            </MotionItem>
          ))}
        </MotionList>
      )}
      {totalPages > 1 ? (
        <div className="flex items-center justify-between gap-3">
          <Button
            variant="outline"
            size="sm"
            disabled={page <= 1 || isFetching}
            onClick={() => setPage((current) => Math.max(1, current - 1))}
          >
            Previous
          </Button>
          <p className="text-xs text-muted-foreground">
            Page {page} of {totalPages}
          </p>
          <Button
            variant="outline"
            size="sm"
            disabled={page >= totalPages || isFetching}
            onClick={() =>
              setPage((current) => Math.min(totalPages, current + 1))
            }
          >
            Next
          </Button>
        </div>
      ) : null}
    </div>
  )
}
