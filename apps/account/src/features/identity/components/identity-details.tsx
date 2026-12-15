"use client"

import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useIdentity } from "../hooks/use-identity"
import { IdentityDetailsCard } from "./identity-details-card"

export function IdentityDetails() {
  const { data: identity, loading, error, reload } = useIdentity()

  if (loading) return <Skeleton className="h-44 w-full rounded-xl" />
  if (error || !identity)
    return <ErrorState description={error ?? undefined} onRetry={reload} />

  return <IdentityDetailsCard identity={identity} />
}
