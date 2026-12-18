"use client"

import { Container } from "@swastholink/ui/components/container"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useDeviceSecurity } from "../hooks/use-device-security"
import { DeviceList } from "./device-list"
import { PasswordConfirmationCard } from "./password-confirmation-card"

/** The signed-in account's devices and their removal lifecycle. */
export function DeviceSettings() {
  const security = useDeviceSecurity()
  const { data, loading, failed, notice, pending } = security

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Devices"
        description="Review browsers and devices signed in to your account and remove ones you no longer use."
      />
      {notice ? (
        <StatusBanner
          tone={notice.tone}
          title={notice.title}
          description={notice.description}
        />
      ) : null}
      {security.needsPassword ? (
        <PasswordConfirmationCard
          pending={pending}
          onConfirm={security.confirmPassword}
          description="Recent authentication is required before removing devices."
        />
      ) : null}
      {loading ? (
        <Skeleton className="h-56 w-full rounded-xl" />
      ) : failed ? (
        <ErrorState
          description="Could not load your devices."
          onRetry={security.reload}
        />
      ) : (
        <DeviceList
          devices={data}
          disabled={pending}
          onRemove={security.removeDevice}
        />
      )}
    </Container>
  )
}
