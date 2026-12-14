"use client"

import type { AccountParticipation } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useCallback, useEffect, useState } from "react"
import { apiClient } from "@/lib/api/client"
import { accountPath, routes } from "@/lib/routes"

export default function ParticipationPage() {
  const [items, setItems] = useState<readonly AccountParticipation[]>([])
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
    apiClient.platform.identity
      .participations()
      .then((data) => {
        if (active) setItems(data)
      })
      .catch(() => {
        if (active) setError("Could not load participations.")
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
        title="Participation"
        description="Your additive healthcare contexts across SwasthoLink."
        actions={
          <ButtonLink
            href={accountPath(routes.onboarding.accountType)}
            size="sm"
          >
            Add context
          </ButtonLink>
        }
      />
      {loading ? (
        <Skeleton className="h-44 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={retry} />
      ) : items.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            <p>You have not enrolled in any participation contexts yet.</p>
            <ButtonLink
              href={accountPath(routes.onboarding.accountType)}
              size="sm"
              className="mt-4"
            >
              Start onboarding
            </ButtonLink>
          </CardContent>
        </Card>
      ) : (
        <div className="grid gap-4 md:grid-cols-2">
          {items.map((item) => (
            <Card key={`${item.kind}-${item.id}`}>
              <CardHeader className="flex flex-row items-center justify-between">
                <CardTitle className="text-base capitalize">
                  {item.kind}
                </CardTitle>
                <Badge variant="secondary" className="capitalize">
                  {item.status}
                </Badge>
              </CardHeader>
              <CardContent className="space-y-1 text-xs text-muted-foreground">
                <p>Context ID: {item.id}</p>
                {item.workspaceId ? (
                  <p>Workspace ID: {item.workspaceId}</p>
                ) : null}
              </CardContent>
            </Card>
          ))}
        </div>
      )}
    </div>
  )
}
