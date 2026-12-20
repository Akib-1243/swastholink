"use client"

import { Button, ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Container } from "@swastholink/ui/components/container"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Input } from "@swastholink/ui/components/input"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared"
import { accountPath, routes } from "@/lib/routes"
import { useMfaSettings } from "../hooks/use-mfa-settings"
import { formatMfaDate, recoveryCodeCount } from "../utils/mfa-display"
import { MfaPasswordConfirmation } from "./mfa-password-confirmation"
import { MfaRecoveryCodes } from "./mfa-recovery-codes"

export function AuthenticatorSettings() {
  const mfa = useMfaSettings()
  const { status, loading, failed, notice, pending, needsPassword } = mfa
  const [setupCode, setSetupCode] = useState("")
  const [disableCode, setDisableCode] = useState("")

  async function handleConfirm(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (await mfa.confirmEnrolment(setupCode)) setSetupCode("")
  }

  async function handleDisable(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (await mfa.disable(disableCode)) setDisableCode("")
  }

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Authenticator app"
        description="Use an app on your phone to make sign-in codes."
      />
      {notice ? <StatusBanner tone={notice.tone} title={notice.title} /> : null}
      {needsPassword ? (
        <MfaPasswordConfirmation
          busy={pending}
          onConfirm={mfa.confirmPassword}
        />
      ) : null}
      {mfa.recoveryCodes ? (
        <MfaRecoveryCodes codes={mfa.recoveryCodes} />
      ) : null}
      {loading ? (
        <Skeleton className="h-48 w-full" />
      ) : failed || !status ? (
        <ErrorState
          description="Could not load your authenticator settings."
          onRetry={mfa.reload}
        />
      ) : status.enabled ? (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">Authenticator app is on</CardTitle>
            <CardDescription>
              {status.confirmedAt
                ? `Turned on ${formatMfaDate(status.confirmedAt)}. `
                : ""}
              {recoveryCodeCount(status.recoveryCodesRemaining)} remaining.
            </CardDescription>
          </CardHeader>
          <CardContent className="space-y-4">
            <p className="text-sm text-muted-foreground">
              To replace your backup codes, open Backup codes. To turn two-step
              verification off, enter a code from your authenticator app or one
              of your backup codes.
            </p>
            <form
              onSubmit={handleDisable}
              noValidate
              className="flex flex-col gap-3 sm:max-w-sm"
            >
              <FormField id="disable-code" label="Verification code">
                <Input
                  id="disable-code"
                  type="text"
                  autoComplete="one-time-code"
                  required
                  disabled={pending}
                  value={disableCode}
                  onChange={(e) => setDisableCode(e.target.value)}
                />
              </FormField>
              <Button type="submit" variant="destructive" disabled={pending}>
                {pending ? "Checking..." : "Turn off two-step verification"}
              </Button>
            </form>
            <div className="flex flex-wrap gap-2">
              <ButtonLink
                href={accountPath(routes.security.backupCodes)}
                size="sm"
                variant="outline"
              >
                Backup codes
              </ButtonLink>
              <ButtonLink
                href={accountPath(routes.security.recovery)}
                size="sm"
                variant="outline"
              >
                Recovery options
              </ButtonLink>
            </div>
          </CardContent>
        </Card>
      ) : mfa.setup ? (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">
              Connect your authenticator app
            </CardTitle>
            <CardDescription>
              Add this key to your authenticator app, then enter the 6-digit
              code it shows to finish.
            </CardDescription>
          </CardHeader>
          <CardContent className="space-y-4">
            <div className="space-y-1">
              <p className="text-xs font-medium text-muted-foreground">
                Setup key
              </p>
              <code className="block rounded-lg bg-muted/40 px-3 py-2 font-mono text-sm break-all">
                {mfa.setup.secret}
              </code>
            </div>
            <div className="space-y-1">
              <p className="text-xs font-medium text-muted-foreground">
                Setup link
              </p>
              <code className="block rounded-lg bg-muted/40 px-3 py-2 font-mono text-xs break-all">
                {mfa.setup.otpauthUri}
              </code>
            </div>
            <form
              onSubmit={handleConfirm}
              noValidate
              className="flex flex-col gap-3 sm:max-w-sm"
            >
              <FormField id="confirm-code" label="Code from your app">
                <Input
                  id="confirm-code"
                  type="text"
                  autoComplete="one-time-code"
                  required
                  disabled={pending}
                  value={setupCode}
                  onChange={(e) => setSetupCode(e.target.value)}
                />
              </FormField>
              <Button type="submit" disabled={pending}>
                {pending ? "Checking..." : "Confirm and turn on"}
              </Button>
            </form>
          </CardContent>
        </Card>
      ) : (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">
              Set up an authenticator app
            </CardTitle>
            <CardDescription>
              You will need an authenticator app on your phone. After you turn
              it on, signing in asks for a code from the app, or one of your
              backup codes.
            </CardDescription>
          </CardHeader>
          <CardContent>
            <Button
              type="button"
              onClick={() => void mfa.startSetup()}
              disabled={pending}
            >
              {pending ? "Starting..." : "Start setup"}
            </Button>
          </CardContent>
        </Card>
      )}
    </Container>
  )
}
