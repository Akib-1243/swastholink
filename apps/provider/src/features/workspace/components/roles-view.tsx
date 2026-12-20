"use client"

import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useQuery } from "@tanstack/react-query"
import { useParams } from "next/navigation"
import { providerRequests } from "@/lib/api/provider-requests"

interface IdentityResponse {
  readonly id?: string
  readonly data?: { readonly id?: string }
}

interface RoleAssignment {
  readonly roleCode: string
  readonly roleName: string
  readonly scope: string
  readonly workspaceId: string | null
  readonly workspaceName: string | null
}

const GRID = "grid gap-4 md:grid-cols-2 xl:grid-cols-3"

/** The roles the signed-in account holds: platform-wide and in the workspaces it belongs to. */
function useAccountRoles() {
  return useQuery({
    queryKey: ["provider", "account-roles"],
    queryFn: async () => {
      const me = await providerRequests.get<IdentityResponse>(
        "/api/v1/identity/me",
        { query: {} }
      )
      const accountId = me.id ?? me.data?.id
      if (!accountId) throw new Error("Your account could not be identified.")
      const result = await providerRequests.get<{
        readonly data?: readonly RoleAssignment[]
      }>(
        `/api/v1/authorization/accounts/${encodeURIComponent(accountId)}/roles`,
        { query: {} }
      )
      return result.data ?? []
    },
  })
}

export function WorkspaceRolesView() {
  const params = useParams<{ workspaceId?: string }>()
  const workspaceId = params?.workspaceId
  const roles = useAccountRoles()

  if (roles.isPending) {
    return (
      <div role="status" aria-label="Loading" className={GRID}>
        {[0, 1, 2].map((key) => (
          <Skeleton key={key} className="h-36 w-full rounded-3xl" />
        ))}
      </div>
    )
  }
  if (roles.isError) {
    return (
      <ErrorState
        title="Roles could not be loaded"
        description={
          roles.error instanceof Error
            ? roles.error.message
            : "The request could not be completed."
        }
        onRetry={() => void roles.refetch()}
      />
    )
  }
  if (roles.data.length === 0) {
    return (
      <EmptyState
        icon="shield"
        className="rounded-3xl bg-muted/40"
        title="No roles yet"
        description="Roles granted to your account appear here."
      />
    )
  }

  return (
    <MotionList as="div" className={GRID}>
      {roles.data.map((assignment) => (
        <MotionItem
          key={`${assignment.roleCode}-${assignment.workspaceId ?? "platform"}`}
          as="div"
          className="h-full"
        >
          <Card className="h-full rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 motion-reduce:transition-none">
            <CardHeader>
              <div className="flex items-start justify-between gap-3">
                <CardTitle className="text-base font-semibold tracking-tight">
                  {assignment.roleName}
                </CardTitle>
                <Badge variant="secondary" className="px-2.5 py-1 capitalize">
                  {assignment.scope.replaceAll("_", " ").toLowerCase()}
                </Badge>
              </div>
              <CardDescription>
                {assignment.workspaceId &&
                assignment.workspaceId === workspaceId
                  ? "In this workspace"
                  : (assignment.workspaceName ?? "Platform-wide")}
              </CardDescription>
            </CardHeader>
            <CardContent>
              <dl className="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                <div className="min-w-0">
                  <dt className="text-xs text-muted-foreground">Role code</dt>
                  <dd className="truncate font-medium">
                    {assignment.roleCode}
                  </dd>
                </div>
                <div className="min-w-0">
                  <dt className="text-xs text-muted-foreground">Workspace</dt>
                  <dd className="truncate font-medium">
                    {assignment.workspaceName ?? "All workspaces"}
                  </dd>
                </div>
              </dl>
            </CardContent>
          </Card>
        </MotionItem>
      ))}
    </MotionList>
  )
}
