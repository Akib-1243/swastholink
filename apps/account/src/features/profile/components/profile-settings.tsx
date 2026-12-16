"use client"

import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useProfile } from "../hooks/use-profile"
import { ChangeEmailCard } from "./change-email-card"
import { ProfileDetailsForm } from "./profile-details-form"

export function ProfileSettings() {
  const { data: profile, isPending, isError, refetch } = useProfile()

  if (isPending) return <Skeleton className="h-56 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load your profile."
        onRetry={() => void refetch()}
      />
    )

  return (
    <>
      <ProfileDetailsForm profile={profile} />
      <ChangeEmailCard />
    </>
  )
}
