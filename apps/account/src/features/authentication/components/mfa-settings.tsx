"use client"

import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Container } from "@swastholink/ui/components/container"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { accountPath, routes } from "@/lib/routes"
import { useMfaSettings } from "../hooks/use-mfa-settings"
import { formatMfaDate, recoveryCodeCount } from "../utils/mfa-display"

export function MfaSettings() {
  const mfa = useMfaSettings()
  const { status, loading, failed } = mfa

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Two-step verification"
        description="Add a code from your authenticator app when you sign in."
      />
      {loading ? (
        <Skeleton className="h-44 w-full" />
      ) : failed || !status ? (
        <ErrorState
          description="Could not load your two-step verification settings."
          onRetry={mfa.reload}
        />
      ) : (
        <Card>
          <CardHeader>
            <div className="flex flex-wrap items-center justify-between gap-3">
              <CardTitle className="text-base">Authenticator app</CardTitle>
              <Badge variant={status.enabled ? "success" : "outline"}>
                {status.enabled ? "On" : "Off"}
              </Badge>
            </div>
            <CardDescription>
              {status.enabled
                ? `Signing in asks for a code from your authenticator app${
                    status.confirmedAt
                      ? `, turned on ${formatMfaDate(status.confirmedAt)}`
                      : ""
                  }. ${recoveryCodeCount(status.recoveryCodesRemaining)} left.`
                : "Signing in uses only your email and password until you set up an authenticator app."}
            </CardDescription>
          </CardHeader>
          <CardContent className="flex flex-wrap gap-2">
            <ButtonLink
              href={accountPath(routes.security.authenticator)}
              size="sm"
            >
              {status.enabled ? "Manage authenticator" : "Set up authenticator"}
            </ButtonLink>
            {status.enabled ? (
              <ButtonLink
                href={accountPath(routes.security.backupCodes)}
                size="sm"
                variant="outline"
              >
                Backup codes
              </ButtonLink>
            ) : null}
            <ButtonLink
              href={accountPath(routes.security.recovery)}
              size="sm"
              variant="outline"
            >
              Recovery options
            </ButtonLink>
          </CardContent>
        </Card>
      )}
    </Container>
  )
}
