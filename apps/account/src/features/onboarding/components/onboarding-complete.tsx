"use client"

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
import { siteConfig } from "@/config/site"
import { useParticipations } from "@/features/participation"
import { accountPath, routes } from "@/lib/routes"
import { EnrolledParticipationList } from "./enrolled-participation-list"

export function OnboardingComplete() {
  const { data, isPending } = useParticipations()
  const participations = data ?? []
  const hasPatient = participations.some((p) => p.kind === "patient")
  const workspaceId = participations.find((p) => p.workspaceId)?.workspaceId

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
        {isPending ? (
          <Skeleton className="h-20 w-full" />
        ) : (
          <EnrolledParticipationList participations={participations} />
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
        {workspaceId ? (
          <ButtonLink
            href={`${siteConfig.providerUrl}/w/${workspaceId}`}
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
