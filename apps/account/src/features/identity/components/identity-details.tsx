"use client"

import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useIdentity } from "../hooks/use-identity"
import { IdentityDetailsCard } from "./identity-details-card"

export function IdentityDetails() {
  const { data: identity, isPending, isError, refetch } = useIdentity()

  if (isPending) return <Skeleton className="h-44 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load identity details."
        onRetry={() => void refetch()}
      />
    )

  return <IdentityDetailsCard identity={identity} />
}
