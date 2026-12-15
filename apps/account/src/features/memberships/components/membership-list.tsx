"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useMemberships } from "../hooks/use-memberships"
import { MembershipCard } from "./membership-card"

export function MembershipList() {
  const { data: items, loading, error, reload } = useMemberships()

  if (loading) return <Skeleton className="h-44 w-full rounded-xl" />
  if (error || !items)
    return <ErrorState description={error ?? undefined} onRetry={reload} />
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
