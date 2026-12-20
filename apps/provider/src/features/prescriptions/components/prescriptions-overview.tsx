"use client"

import { useQuery } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { SectionCard } from "@/components/shared/section-card"
import { prescriptionApi, type Prescription } from "./prescription-workspace"

function when(value: string): string {
  const date = new Date(value)

  if (Number.isNaN(date.getTime())) {
    return value
  }

  return date.toLocaleString("en-GB", {
    timeZone: "Asia/Dhaka",
    dateStyle: "medium",
    timeStyle: "short",
  })
}

function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "The list could not be loaded."
}

/**
 * Every prescription signed in this workspace, newest first.
 *
 * Prescriptions are written from a patient's chart, so this is a read-only
 * overview: it answers "what was prescribed lately" without a patient open.
 */
export function PrescriptionsOverview({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const prescriptions = useQuery({
    queryKey: ["provider", "prescriptions", "overview", workspaceId],
    queryFn: () =>
      prescriptionApi.list({ workspaceId, perPage: 50, status: undefined }),
    enabled: workspaceId.length > 0,
  })

  if (prescriptions.isPending) {
    return (
      <SectionCard title="Recent prescriptions">
        <p className="text-sm text-muted-foreground">Loading…</p>
      </SectionCard>
    )
  }

  if (prescriptions.isError) {
    return (
      <SectionCard title="Recent prescriptions">
        <p role="alert" className="text-sm text-destructive">
          {reasonFor(prescriptions.error)}
        </p>
        <Button variant="outline" onClick={() => void prescriptions.refetch()}>
          Try again
        </Button>
      </SectionCard>
    )
  }

  const data: readonly Prescription[] = prescriptions.data.data

  return (
    <SectionCard
      title="Recent prescriptions"
      description="Open one to see its medicines, or cancel it while it is still unused."
    >
      {data.length === 0 ? (
        <EmptyState
          icon="clipboard-check"
          title="No prescriptions yet"
          description="Prescriptions signed in this workspace will be listed here."
        />
      ) : (
        <ul className="space-y-3">
          {data.map((prescription) => (
            <li
              key={prescription.id}
              className="rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <Link
                  href={`/w/${encodeURIComponent(workspaceId)}/prescriptions/${encodeURIComponent(prescription.id)}`}
                  className="text-sm font-semibold text-primary hover:underline"
                >
                  {prescription.cancelled ? "Cancelled · " : ""}
                  {when(prescription.record.eventAt)}
                </Link>
                <Link
                  href={`/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(prescription.record.patientId)}`}
                  className="text-xs font-semibold text-primary hover:underline"
                >
                  Open the patient
                </Link>
              </div>
              <p className="mt-1 text-sm">
                {prescription.items.length === 0
                  ? prescription.medication
                  : prescription.items
                      .map(
                        (line) =>
                          `${line.medicationName} — ${line.doseText}, ${line.frequencyText}`
                      )
                      .join("; ")}
              </p>
            </li>
          ))}
        </ul>
      )}
    </SectionCard>
  )
}
