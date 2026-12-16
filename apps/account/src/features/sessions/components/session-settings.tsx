"use client"

import { Button } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useSessionSecurity } from "../hooks/use-session-security"
import { ActiveSessionList } from "./active-session-list"
import { PasswordConfirmationCard } from "./password-confirmation-card"
import { SecurityActivityList } from "./security-activity-list"

export function SessionSettings() {
  const security = useSessionSecurity()
  const { data, loading, failed, notice, pending } = security

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Sessions & Security Activity"
        description="Review active browser sessions and recent account security events."
        actions={
          <Button
            variant="outline"
            size="sm"
            disabled={pending || loading}
            onClick={security.revokeOthers}
          >
            Sign out other sessions
          </Button>
        }
      />
      {notice ? <StatusBanner tone={notice.tone} title={notice.title} /> : null}
      {security.needsPassword ? (
        <PasswordConfirmationCard
          pending={pending}
          onConfirm={security.confirmPassword}
        />
      ) : null}
      {loading ? (
        <Skeleton className="h-56 w-full rounded-xl" />
      ) : failed || !data ? (
        <ErrorState
          description="Could not load sessions and security activity."
          onRetry={security.reload}
        />
      ) : (
        <div className="grid gap-6 lg:grid-cols-2">
          <ActiveSessionList
            sessions={data.sessions}
            disabled={pending}
            onRevoke={security.revokeOne}
          />
          <SecurityActivityList events={data.activity} />
        </div>
      )}
    </Container>
  )
}
