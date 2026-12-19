"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useMemberships } from "../hooks/use-memberships"
import { MembershipCard } from "./membership-card"

export function MembershipList() {
  const { data: items, isPending, isError, refetch } = useMemberships()

  if (isPending) return <Skeleton className="h-44 w-full" />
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
    <MotionList as="div" className="space-y-3">
      {items.map((item) => (
        <MotionItem key={item.id} as="div">
          <MembershipCard membership={item} />
        </MotionItem>
      ))}
    </MotionList>
  )
}
