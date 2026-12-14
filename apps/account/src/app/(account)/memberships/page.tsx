"use client"

import { VerifiedAction } from "@/components/verified-action"

import type { AccountMembershipItem } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useCallback, useEffect, useState } from "react"
import { apiClient } from "@/lib/api/client"

export default function MembershipsPage() {
  const [items, setItems] = useState<readonly AccountMembershipItem[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)

  const retry = useCallback(() => {
    setLoading(true)
    setError(null)
    setReloadKey((k) => k + 1)
  }, [])

  useEffect(() => {
    let active = true
    apiClient.platform.memberships
      .list()
      .then((page) => {
        if (active) setItems(page.data)
      })
      .catch(() => {
        if (active) setError("Could not load workspace memberships.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  return (
    <div className="mx-auto max-w-4xl space-y-6">
      <PageHeader
        title="Memberships"
        description="Your workspace memberships and server-assigned roles."
      />
      {loading ? (
        <Skeleton className="h-44 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={retry} />
      ) : items.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            No workspace memberships found.
          </CardContent>
        </Card>
      ) : (
        <div className="space-y-3">
          {items.map((item) => (
            <Card key={item.id}>
              <CardHeader className="flex flex-row items-center justify-between gap-2">
                <div>
                  <CardTitle className="text-base">
                    {item.workspaceName || item.workspaceId}
                  </CardTitle>
                  <CardDescription className="font-mono text-xs">
                    {item.workspaceId}
                  </CardDescription>
                </div>
                <div className="flex flex-wrap gap-1.5">
                  {item.roles.map((role) => (
                    <Badge key={role} variant="outline">
                      {role}
                    </Badge>
                  ))}
                  <Badge variant="secondary" className="capitalize">
                    {item.status}
                  </Badge>
                </div>
              </CardHeader>
              {item.organizationId &&
                item.status === "active" &&
                item.roles.includes("workspace_owner") && (
                  <CardContent>
                    <details>
                      <summary className="cursor-pointer text-sm font-medium">
                        Invite a workspace member
                      </summary>
                      <div className="mt-4 max-w-md">
                        <VerifiedAction workspaceId={item.workspaceId} />
                      </div>
                    </details>
                  </CardContent>
                )}
            </Card>
          ))}
        </div>
      )}
    </div>
  )
}
