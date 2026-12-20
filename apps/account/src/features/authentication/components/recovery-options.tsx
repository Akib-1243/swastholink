"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { accountPath, routes } from "@/lib/routes"
import { useMfaSettings } from "../hooks/use-mfa-settings"
import { recoveryCodeCount } from "../utils/mfa-display"

export function RecoveryOptions() {
  const mfa = useMfaSettings()
  const { status, loading, failed } = mfa
  const backupDescription = loading
    ? "Checking your two-step verification status..."
    : failed || !status
      ? "Could not load your two-step verification status."
      : status.enabled
        ? `${recoveryCodeCount(status.recoveryCodesRemaining)} remaining. Use one when you cannot reach your authenticator app.`
        : "Backup codes come with two-step verification, which is off. Set up an authenticator app to get them."

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Account recovery"
        description="How you get back in if you forget your password or lose your phone."
      />
      <div className="grid gap-4 lg:grid-cols-2">
        <Card>
          <CardHeader>
            <CardTitle className="text-base">
              Reset your password by email
            </CardTitle>
            <CardDescription>
              We email a reset link to your verified address. Recovery links
              only reach a verified email.
            </CardDescription>
          </CardHeader>
          <CardContent className="flex flex-wrap gap-2">
            <ButtonLink
              href={accountPath(routes.auth.forgotPassword)}
              size="sm"
            >
              Send a reset link
            </ButtonLink>
            <ButtonLink
              href={accountPath(routes.auth.verifyEmail)}
              size="sm"
              variant="outline"
            >
              Verify your email
            </ButtonLink>
          </CardContent>
        </Card>
        <Card>
          <CardHeader>
            <CardTitle className="text-base">Backup codes</CardTitle>
            <CardDescription>{backupDescription}</CardDescription>
          </CardHeader>
          <CardContent>
            <ButtonLink
              href={accountPath(
                status?.enabled
                  ? routes.security.backupCodes
                  : routes.security.authenticator
              )}
              size="sm"
              variant="outline"
            >
              {status?.enabled ? "Manage backup codes" : "Set up authenticator"}
            </ButtonLink>
          </CardContent>
        </Card>
      </div>
      <p className="text-sm text-muted-foreground">
        A recovery phone is not offered yet. Email reset and backup codes are
        the recovery methods available now.
      </p>
    </Container>
  )
}
