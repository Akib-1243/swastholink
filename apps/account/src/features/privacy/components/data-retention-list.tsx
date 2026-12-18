"use client"

import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useDataRetentionRules } from "../hooks/use-privacy-records"
import { DataRetentionCard } from "./data-retention-card"

/** How long each kind of data is kept. */
export function DataRetentionList() {
  const { data, isPending, isError, refetch } = useDataRetentionRules()

  if (isPending) return <Skeleton className="h-32 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load the retention rules."
        onRetry={() => void refetch()}
      />
    )

  const rules = data?.data ?? []

  if (rules.length === 0) {
    return <EmptyCard message="No retention rules have been published yet." />
  }

  return (
    <div className="space-y-3">
      {rules.map((rule) => (
        <DataRetentionCard key={rule.id} rule={rule} />
      ))}
    </div>
  )
}
