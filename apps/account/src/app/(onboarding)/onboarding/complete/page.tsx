"use client"

import type { AccountParticipation } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useEffect, useState } from "react"
import { siteConfig } from "@/config/site"
import { apiClient } from "@/lib/api/client"
import { accountPath, routes } from "@/lib/routes"

export default function OnboardingCompletePage() {
  const [items, setItems] = useState<readonly AccountParticipation[] | null>(
    null
  )

  useEffect(() => {
    apiClient.platform.identity
      .participations()
      .then(setItems)
      .catch(() => setItems([]))
  }, [])

  const hasPatient = items?.some((p) => p.kind === "patient") ?? false
  const providerWs = items?.find((p) => p.workspaceId)?.workspaceId

  return (
    <Card className="w-full max-w-lg">
      <CardHeader>
        <CardTitle className="text-xl">Enrollment updated</CardTitle>
        <CardDescription>
          Your active SwasthoLink participations are derived directly from the
          server.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        <StatusBanner
          tone="success"
          title="Setup recorded"
          description="Professional and organization profiles remain pending until verified by a platform reviewer."
        />
        {items === null ? (
          <Skeleton className="h-20 w-full" />
        ) : (
          <div className="space-y-2">
            {items.map((item) => (
              <div
                key={`${item.kind}-${item.id}`}
                className="flex items-center justify-between rounded-lg border px-3 py-2 text-sm"
              >
                <span className="font-medium capitalize">{item.kind}</span>
                <Badge variant="secondary" className="capitalize">
                  {item.status}
                </Badge>
              </div>
            ))}
          </div>
        )}
      </CardContent>
      <CardFooter className="flex flex-wrap gap-2">
        <ButtonLink href={accountPath(routes.account.overview)} size="sm">
          Go to Account overview
        </ButtonLink>
        {hasPatient ? (
          <ButtonLink
            href={`${siteConfig.portalUrl}/dashboard`}
            variant="outline"
            size="sm"
          >
            Open Patient Portal
          </ButtonLink>
        ) : null}
        {providerWs ? (
          <ButtonLink
            href={`${siteConfig.providerUrl}/w/${providerWs}`}
            variant="outline"
            size="sm"
          >
            Open Provider Workspace
          </ButtonLink>
        ) : null}
      </CardFooter>
    </Card>
  )
}
