"use client"

import { Button } from "@swastholink/ui/components/button"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatCard } from "@swastholink/ui/components/stat-card"
import { useSystemHealth } from "../hooks/use-system-health"

type Settled =
  | {
      readonly status: "fulfilled"
      readonly value: { readonly status?: string }
    }
  | { readonly status: "rejected"; readonly reason: unknown }

function statusOf(result: Settled) {
  if (result.status === "rejected") return "Unavailable"
  const value = result.value.status ?? "Unknown"
  return value.charAt(0).toUpperCase() + value.slice(1)
}

function noteOf(result: Settled, ok: string) {
  return result.status === "fulfilled" ? ok : "The probe did not answer."
}

/** Live probes of the API health and readiness endpoints. */
export function SystemHealthView() {
  const health = useSystemHealth()

  if (health.isPending) {
    return (
      <div
        role="status"
        aria-label="Loading"
        className="grid gap-4 md:grid-cols-2"
      >
        <Skeleton className="h-32 w-full rounded-3xl" />
        <Skeleton className="h-32 w-full rounded-3xl" />
      </div>
    )
  }
  if (health.isError) {
    return (
      <ErrorState
        title="System health could not be probed"
        description="The health endpoints did not answer. Try again in a moment."
        onRetry={() => void health.refetch()}
      />
    )
  }

  const { health: api, ready } = health.data
  return (
    <div className="space-y-4">
      <MotionList as="div" className="grid gap-4 md:grid-cols-2">
        <MotionItem as="div" className="h-full">
          <StatCard
            className="h-full"
            icon="server"
            label="API health"
            value={statusOf(api)}
            note={noteOf(api, "The API answered the health probe.")}
          />
        </MotionItem>
        <MotionItem as="div" className="h-full">
          <StatCard
            className="h-full"
            icon="activity"
            label="Readiness"
            value={statusOf(ready)}
            note={noteOf(ready, "The API reports it is ready for traffic.")}
          />
        </MotionItem>
      </MotionList>
      <Button
        size="sm"
        variant="outline"
        className="rounded-full"
        onClick={() => void health.refetch()}
      >
        Probe again
      </Button>
    </div>
  )
}
