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
import { recoveryCodeCount } from "../utils/mfa-display"
import { MfaPasswordConfirmation } from "./mfa-password-confirmation"
import { MfaRecoveryCodes } from "./mfa-recovery-codes"

export function BackupCodesSettings() {
  const mfa = useMfaSettings()
  const { status, loading, failed, notice, pending, needsPassword } = mfa
  const [code, setCode] = useState("")

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (await mfa.regenerate(code)) setCode("")
  }

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Backup codes"
        description="One-time codes for when you cannot use your phone."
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
        <Skeleton className="h-44 w-full" />
      ) : failed || !status ? (
        <ErrorState
          description="Could not load your backup code settings."
          onRetry={mfa.reload}
        />
      ) : !status.enabled ? (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">
              Backup codes come with two-step verification
            </CardTitle>
            <CardDescription>
              Turn on an authenticator app first. Then you get eight backup
              codes, each good for one sign-in.
            </CardDescription>
          </CardHeader>
          <CardContent>
            <ButtonLink
              href={accountPath(routes.security.authenticator)}
              size="sm"
            >
              Set up authenticator
            </ButtonLink>
          </CardContent>
        </Card>
      ) : (
        <Card>
          <CardHeader>
            <CardTitle className="text-base">
              {recoveryCodeCount(status.recoveryCodesRemaining)} remaining
            </CardTitle>
            <CardDescription>
              Generating new codes stops the old ones from working at once.
              Enter a code from your authenticator app or one of your current
              backup codes.
            </CardDescription>
          </CardHeader>
          <CardContent>
            <form
              onSubmit={handleSubmit}
              noValidate
              className="flex flex-col gap-3 sm:max-w-sm"
            >
              <FormField id="backup-code-confirm" label="Verification code">
                <Input
                  id="backup-code-confirm"
                  type="text"
                  autoComplete="one-time-code"
                  required
                  disabled={pending}
                  value={code}
                  onChange={(e) => setCode(e.target.value)}
                />
              </FormField>
              <Button type="submit" disabled={pending}>
                {pending ? "Checking..." : "Generate new backup codes"}
              </Button>
            </form>
          </CardContent>
        </Card>
      )}
    </Container>
  )
}
