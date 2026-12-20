"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useDataSubjectRequests } from "../hooks/use-privacy-records"
import { DataSubjectRequestCard } from "./data-subject-request-card"

/** The data-subject requests the signed-in account raised. */
export function DataSubjectRequestList() {
  const { data, isPending, isError, refetch } = useDataSubjectRequests()

  if (isPending) return <Skeleton className="h-32 w-full" />
  if (isError)
    return (
      <ErrorState
        description="Could not load your requests."
        onRetry={() => void refetch()}
      />
    )

  const requests = data?.data ?? []

  if (requests.length === 0) {
    return (
      <EmptyCard message="You have not raised any requests about your data." />
    )
  }

  return (
    <div className="space-y-3">
      {requests.map((subjectRequest) => (
        <DataSubjectRequestCard
          key={subjectRequest.id}
          subjectRequest={subjectRequest}
        />
      ))}
    </div>
  )
}
