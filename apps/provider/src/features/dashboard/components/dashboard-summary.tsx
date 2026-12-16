"use client"
import { Read, useScope } from "@/features/workspace/care"
import { StatGrid } from "@/components/shared/stat-grid"

export function DashboardSummary() {
  const { workspaceId } = useScope()
  return (
    <Read<{
      patients: number
      today: number | null
      pending: number | null
      completed: number
    }>
      path="dashboards/workspace"
      query={{ workspaceId }}
    >
      {(stats) => (
        <StatGrid
          stats={[
            {
              value: stats.patients ?? "Unavailable",
              label: "Total patients",
              note: "Connected or sharing patients",
              icon: "users",
            },
            {
              value: stats.today ?? "Unavailable",
              label: "Today's appointments",
              note: "Your visits today in Dhaka",
              icon: "calendar",
            },
            {
              value: stats.pending ?? "Unavailable",
              label: "Pending appointments",
              note: "Your upcoming requests",
              icon: "clock",
            },
            {
              value: stats.completed ?? "Unavailable",
              label: "Completed visits",
              note: "Visible completed encounters",
              icon: "activity",
            },
          ]}
        />
      )}
    </Read>
  )
}
