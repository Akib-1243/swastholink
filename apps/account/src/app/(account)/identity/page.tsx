"use client"

import type { AccountIdentity } from "@swastholink/contracts"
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

export default function IdentityPage() {
  const [identity, setIdentity] = useState<AccountIdentity | null>(null)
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
      .me()
      .then((data) => {
        if (active) setIdentity(data)
      })
      .catch(() => {
        if (active) setError("Could not load identity details.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  return (
    <div className="mx-auto max-w-3xl space-y-6">
      <PageHeader
        title="Identity"
        description="Your canonical SwasthoLink identity record."
        actions={
          <ButtonLink
            href={accountPath(routes.account.profile)}
            size="sm"
            variant="outline"
          >
            Edit profile
          </ButtonLink>
        }
      />
      {loading ? (
        <Skeleton className="h-44 w-full rounded-xl" />
      ) : error || !identity ? (
        <ErrorState description={error ?? undefined} onRetry={retry} />
      ) : (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">{identity.name}</CardTitle>
          </CardHeader>
          <CardContent className="grid gap-3 text-sm sm:grid-cols-2">
            <div>
              <p className="text-xs text-muted-foreground">Canonical ID</p>
              <p className="font-mono">{identity.id}</p>
            </div>
            <div>
              <p className="text-xs text-muted-foreground">Email</p>
              <p>{identity.email}</p>
            </div>
            <div>
              <p className="text-xs text-muted-foreground">Account status</p>
              <Badge variant="secondary" className="mt-1 capitalize">
                {identity.status}
              </Badge>
            </div>
            <div>
              <p className="text-xs text-muted-foreground">
                Email verification
              </p>
              <Badge
                variant={identity.emailVerified ? "default" : "outline"}
                className="mt-1"
              >
                {identity.emailVerified ? "Verified" : "Pending verification"}
              </Badge>
            </div>
          </CardContent>
        </Card>
      )}
    </div>
  )
}
