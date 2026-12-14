"use client"

import { AccountActionConfirmation } from "@/components/account-action-confirmation"
import type { AccountSessionResponse } from "@swastholink/contracts"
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
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useCallback, useEffect, useState } from "react"
import { siteConfig } from "@/config/site"
import { apiClient } from "@/lib/api/client"
import { accountPath, routes } from "@/lib/routes"

export default function OverviewPage() {
  const [session, setSession] = useState<AccountSessionResponse | null>(null)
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
    apiClient.platform.auth
      .session()
      .then((data) => {
        if (active) setSession(data)
      })
      .catch(() => {
        if (active) setError("Could not load your account overview.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey])

  if (loading) {
    return (
      <div className="mx-auto max-w-5xl space-y-6">
        <Skeleton className="h-10 w-64" />
        <div className="grid gap-4 md:grid-cols-2">
          <Skeleton className="h-44 w-full rounded-xl" />
          <Skeleton className="h-44 w-full rounded-xl" />
        </div>
      </div>
    )
  }

  if (error || !session) {
    return (
      <div className="mx-auto max-w-3xl">
        <ErrorState
          title="Unable to load overview"
          description={error ?? "Your session could not be resolved."}
          onRetry={retry}
        />
      </div>
    )
  }

  const hasPatient = session.participations.some((p) => p.kind === "patient")
  const firstWorkspace = session.memberships.find((m) => m.status === "active")
  const hasAdmin = session.capabilities.some(
    (c) => c.scope === "platform" && c.code === "admin.enter"
  )

  return (
    <div className="mx-auto max-w-5xl space-y-6">
      <AccountActionConfirmation />
      <PageHeader
        title={`Welcome back, ${session.identity.name}`}
        description="Manage your SwasthoLink identity, participations, workspaces, and security."
        actions={
          <ButtonLink
            href={accountPath(routes.onboarding.accountType)}
            size="sm"
          >
            Add participation
          </ButtonLink>
        }
      />

      {!session.identity.emailVerified ? (
        <StatusBanner
          tone="warning"
          title="Email address not verified"
          description="Verify your email to unlock full clinical and organization workflows."
          action={
            <ButtonLink
              href={accountPath(routes.auth.verifyEmail)}
              size="sm"
              variant="outline"
            >
              Verify email
            </ButtonLink>
          }
        />
      ) : null}

      <div className="grid gap-4 md:grid-cols-2">
        <Card>
          <CardHeader>
            <CardTitle className="text-base">Identity & Status</CardTitle>
            <CardDescription>{session.identity.email}</CardDescription>
          </CardHeader>
          <CardContent className="flex flex-wrap items-center gap-2">
            <Badge variant="secondary" className="capitalize">
              {session.identity.status}
            </Badge>
            <Badge
              variant={session.identity.emailVerified ? "default" : "outline"}
            >
              {session.identity.emailVerified
                ? "Email verified"
                : "Email unverified"}
            </Badge>
            <div className="mt-4 flex w-full gap-2">
              <ButtonLink
                href={accountPath(routes.account.profile)}
                size="sm"
                variant="outline"
              >
                Edit profile
              </ButtonLink>
              <ButtonLink
                href={accountPath(routes.security.sessions)}
                size="sm"
                variant="ghost"
              >
                Active sessions
              </ButtonLink>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle className="text-base">Eligible Applications</CardTitle>
            <CardDescription>
              Destinations enabled by your live server-derived participations.
            </CardDescription>
          </CardHeader>
          <CardContent className="flex flex-wrap gap-2">
            {hasPatient ? (
              <ButtonLink href={`${siteConfig.portalUrl}/dashboard`} size="sm">
                Patient Portal
              </ButtonLink>
            ) : null}
            {firstWorkspace ? (
              <ButtonLink
                href={`${siteConfig.providerUrl}/w/${firstWorkspace.workspaceId}`}
                size="sm"
                variant="outline"
              >
                Provider Workspace
              </ButtonLink>
            ) : null}
            {hasAdmin ? (
              <ButtonLink
                href={`${siteConfig.adminUrl}/dashboard`}
                size="sm"
                variant="outline"
              >
                Admin Console
              </ButtonLink>
            ) : null}
            {!hasPatient && !firstWorkspace && !hasAdmin ? (
              <p className="text-sm text-muted-foreground">
                No application workspaces enrolled yet. Add a participation to
                get started.
              </p>
            ) : null}
          </CardContent>
        </Card>
      </div>
    </div>
  )
}
