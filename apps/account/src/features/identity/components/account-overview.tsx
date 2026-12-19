"use client"

import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { accountPath, routes } from "@/lib/routes"
import { useAccountSession } from "../hooks/use-account-session"
import { AccountChecklist } from "./account-checklist"
import { ApplicationLinksCard } from "./application-links-card"
import { ConfirmLinkCard } from "./confirm-link-card"
import { IdentityStatusCard } from "./identity-status-card"
import { QuickLinks } from "./quick-links"

export function AccountOverview() {
  const { data: session, isPending, isError, refetch } = useAccountSession()

  if (isPending) {
    return (
      <Container padding="none" className="max-w-5xl space-y-6">
        <Skeleton className="h-10 w-64" />
        <div className="grid gap-4 md:grid-cols-2">
          <Skeleton className="h-44 w-full" />
          <Skeleton className="h-44 w-full" />
        </div>
      </Container>
    )
  }

  if (isError) {
    return (
      <Container padding="none" className="max-w-3xl">
        <ErrorState
          title="Unable to load overview"
          description="Could not load your account overview."
          onRetry={() => void refetch()}
        />
      </Container>
    )
  }

  return (
    <Container padding="none" className="max-w-5xl space-y-6">
      <ConfirmLinkCard />
      <PageHeader
        title={`Welcome back, ${session.identity.name}`}
        description="Your details, roles, workspaces and security in one place."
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
      <AccountChecklist session={session} />
      <div className="grid gap-4 md:grid-cols-2">
        <IdentityStatusCard identity={session.identity} />
        <ApplicationLinksCard session={session} />
      </div>
      <QuickLinks />
    </Container>
  )
}
