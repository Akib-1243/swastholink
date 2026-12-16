"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useVerificationRequests } from "../hooks/use-verification-requests"
import { VerificationCard } from "./verification-card"
import { isLatestRequest } from "../utils/is-latest-request"

export function VerificationList() {
  const { data: items, isPending, isError, refetch } = useVerificationRequests()

  if (isPending) return <Skeleton className="h-44 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load verification requests."
        onRetry={() => void refetch()}
      />
    )
  if (items.length === 0)
    return <EmptyCard message="No verification requests submitted yet." />

  return (
    <div className="space-y-3">
      {items.map((item) => (
        <VerificationCard
          key={item.id}
          request={item}
          canResubmit={
            item.status === "rejected" && isLatestRequest(items, item)
          }
          onResubmitted={() => void refetch()}
        />
      ))}
    </div>
  )
}
