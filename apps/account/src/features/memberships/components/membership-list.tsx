"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useMemberships } from "../hooks/use-memberships"
import { MembershipCard } from "./membership-card"

export function MembershipList() {
  const { data: items, isPending, isError, refetch } = useMemberships()

  if (isPending) return <Skeleton className="h-44 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load workspace memberships."
        onRetry={() => void refetch()}
      />
    )
  if (items.length === 0)
    return <EmptyCard message="No workspace memberships found." />

  return (
    <div className="space-y-3">
      {items.map((item) => (
        <MembershipCard key={item.id} membership={item} />
      ))}
    </div>
  )
}
