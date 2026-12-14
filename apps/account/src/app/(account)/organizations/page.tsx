"use client"

import type { AccountOrganization } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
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
import { accountPath, routes } from "@/lib/routes"

export default function OrganizationsPage() {
  const [orgs, setOrgs] = useState<readonly AccountOrganization[]>([])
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
    apiClient.platform.organizations
      .list()
      .then((page) => {
        if (active) setOrgs(page.data)
      })
      .catch(() => {
        if (active) setError("Could not load organizations.")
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
        title="Organizations"
        description="Healthcare organizations where you hold an active workspace membership."
        actions={
          <ButtonLink
            href={accountPath(routes.onboarding.organization)}
            size="sm"
          >
            Register organization
          </ButtonLink>
        }
      />
      {loading ? (
        <Skeleton className="h-44 w-full rounded-xl" />
      ) : error ? (
        <ErrorState description={error} onRetry={retry} />
      ) : orgs.length === 0 ? (
        <Card>
          <CardContent className="py-10 text-center text-sm text-muted-foreground">
            <p>You do not belong to any healthcare organizations yet.</p>
            <ButtonLink
              href={accountPath(routes.onboarding.organization)}
              size="sm"
              className="mt-4"
            >
              Register an organization
            </ButtonLink>
          </CardContent>
        </Card>
      ) : (
        <div className="grid gap-4 md:grid-cols-2">
          {orgs.map((org) => (
            <Card key={org.id}>
              <CardHeader className="flex flex-row items-start justify-between gap-2">
                <div>
                  <CardTitle className="text-base">{org.name}</CardTitle>
                  <CardDescription>{org.slug}</CardDescription>
                </div>
                <Badge variant="secondary" className="capitalize">
                  {org.status}
                </Badge>
              </CardHeader>
            </Card>
          ))}
        </div>
      )}
    </div>
  )
}
