"use client"
import { Read, moment, type Page, useScope } from "@/features/workspace"
import Link from "next/link"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { SectionCard } from "@/components/shared/section-card"

export function RecentActivity() {
  const { workspaceId } = useScope()
  return (
    <SectionCard
      title="Recent activity"
      description="Updates from your workspace"
    >
      <Read<
        Page<{
          id: string
          patientId: string
          recordKind: string
          eventAt: string
        }>
      >
        path="patient-records"
        query={{ workspaceId, perPage: 5 }}
      >
        {(page) =>
          page.data.length ? (
            page.data.map((r) => (
              <Link
                className="flex items-center gap-2 rounded-2xl px-3 py-2.5 text-sm font-medium text-primary ui-feedback hover:bg-primary/5"
                key={r.id}
                href={
                  "/w/" + workspaceId + "/patients/" + r.patientId + "/timeline"
                }
              >
                {r.recordKind.replaceAll("_", " ")} · {moment(r.eventAt)}
              </Link>
            ))
          ) : (
            <EmptyState
              icon="activity"
              title="No recent records"
              description="Patient and practice updates will be listed here."
            />
          )
        }
      </Read>
    </SectionCard>
  )
}
