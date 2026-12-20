"use client"

import type { AccountCapability } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useCapabilities } from "../hooks/use-capabilities"

/** The permissions the server gives the signed-in account, grouped by scope. */
export function AccessCapabilities() {
  const { data, isPending, isError, refetch } = useCapabilities()

  if (isPending) return <Skeleton className="h-56 w-full" />
  if (isError) {
    return (
      <ErrorState
        description="Could not load the permissions for your account."
        onRetry={() => void refetch()}
      />
    )
  }

  const platform = data.filter((capability) => capability.scope === "platform")
  const workspace = data.filter(
    (capability) => capability.scope === "workspace"
  )

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Account permissions</CardTitle>
        <CardDescription>
          Calculated by the server from your active roles, memberships, and
          temporary access.
        </CardDescription>
      </CardHeader>
      <CardContent>
        {data.length === 0 ? (
          <p className="text-sm text-muted-foreground" role="status">
            No permissions are assigned to this account.
          </p>
        ) : (
          <div className="space-y-6">
            <CapabilityGroup title="Platform" capabilities={platform} />
            <CapabilityGroup title="Workspace" capabilities={workspace} />
          </div>
        )}
      </CardContent>
    </Card>
  )
}

function CapabilityGroup({
  title,
  capabilities,
}: {
  readonly title: string
  readonly capabilities: readonly AccountCapability[]
}) {
  if (capabilities.length === 0) return null

  return (
    <section className="space-y-3" aria-label={`${title} permissions`}>
      <h2 className="text-sm font-semibold">{title} permissions</h2>
      <ul className="divide-y rounded-2xl bg-card shadow-sm shadow-foreground/5">
        {capabilities.map((capability) => (
          <li
            key={`${capability.scope}-${capability.workspaceId ?? "platform"}-${capability.code}`}
            className="flex flex-col gap-2 p-3 sm:flex-row sm:items-center sm:justify-between"
          >
            <div className="min-w-0">
              <p className="font-mono text-sm break-all">{capability.code}</p>
              {capability.workspaceId ? (
                <p className="text-xs break-all text-muted-foreground">
                  Workspace {capability.workspaceId}
                </p>
              ) : null}
            </div>
            <Badge variant="secondary" className="capitalize">
              {capability.scope}
            </Badge>
          </li>
        ))}
      </ul>
    </section>
  )
}
