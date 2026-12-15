"use client"

import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useProfile } from "../hooks/use-profile"
import { ChangeEmailCard } from "./change-email-card"
import { ProfileDetailsForm } from "./profile-details-form"

export function ProfileSettings() {
  const { data: profile, loading, error, reload } = useProfile()

  if (loading) return <Skeleton className="h-56 w-full rounded-xl" />
  if (error || !profile)
    return <ErrorState description={error ?? undefined} onRetry={reload} />

  return (
    <>
      <ProfileDetailsForm profile={profile} />
      <ChangeEmailCard />
    </>
  )
}
