import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getClinicalEntry } from "../api/get-clinical-entry"
import { clinicalEntryFields } from "../schemas/clinical-entry-detail"
import type { ClinicalEntryKind } from "../schemas/clinical-entry-list"

const recordStatusLabels = {
  final: { label: "Final", variant: "default" },
  amended: { label: "Corrected", variant: "warning" },
  entered_in_error: { label: "Entered in error", variant: "destructive" },
} as const

const clinicalStatusLabels = {
  active: "Active",
  inactive: "Inactive",
  resolved: "Resolved",
} as const

function formatTimestamp(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  const formatted = new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
  return `${formatted} (Dhaka)`
}

export async function ClinicalEntryDetail({
  kind,
  id,
}: {
  readonly kind: ClinicalEntryKind
  readonly id: string
}) {
  const entry = await getClinicalEntry(kind, id).catch(() => null)
  const backPath = routes.health.conditions

  if (entry === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This entry could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={backPath}
          >
            Back to the list
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const isError = entry.record.status === "entered_in_error"
  const recordStatus = recordStatusLabels[entry.record.status]
  const fields = clinicalEntryFields(entry)
  const source =
    entry.record.source?.system ??
    (entry.record.sourceKind === "external_system"
      ? "External system"
      : entry.record.author?.name ?? "Clinician")

  return (
    <div className="space-y-4">
      <Card size="sm">
        <CardHeader>
          <CardTitle>
            <h1 className={cn("break-words", isError && "line-through")}>
              {fields.title}
            </h1>
          </CardTitle>
          <CardDescription>
            {formatTimestamp(entry.record.eventAt)} · Source: {source}
          </CardDescription>
          <div className="flex flex-wrap gap-2">
            {fields.clinicalStatus && !isError ? (
              <Badge
                variant={
                  fields.clinicalStatus === "active" ? "info" : "outline"
                }
              >
                {clinicalStatusLabels[fields.clinicalStatus]}
              </Badge>
            ) : null}
            {entry.record.status === "final" ? null : (
              <Badge variant={recordStatus.variant}>{recordStatus.label}</Badge>
            )}
          </div>
          {isError ? (
            <p className="text-xs text-destructive">
              Kept for history only. Do not rely on this entry.
            </p>
          ) : null}
        </CardHeader>
      </Card>

      <dl className="grid gap-3 text-sm sm:grid-cols-2">
        {fields.onsetDate ? (
          <div>
            <dt className="text-muted-foreground">Started</dt>
            <dd>{fields.onsetDate}</dd>
          </div>
        ) : null}
        {fields.startsOn ? (
          <div>
            <dt className="text-muted-foreground">Period</dt>
            <dd>
              {fields.endsOn
                ? `${fields.startsOn} to ${fields.endsOn}`
                : `From ${fields.startsOn}`}
            </dd>
          </div>
        ) : null}
        {fields.goalText ? (
          <div>
            <dt className="text-muted-foreground">Goal</dt>
            <dd>{fields.goalText}</dd>
          </div>
        ) : null}
        {fields.note ? (
          <div>
            <dt className="text-muted-foreground">Note</dt>
            <dd>{fields.note}</dd>
          </div>
        ) : null}
        {fields.manufacturer ? (
          <div>
            <dt className="text-muted-foreground">Manufacturer</dt>
            <dd>{fields.manufacturer}</dd>
          </div>
        ) : null}
        <div>
          <dt className="text-muted-foreground">Care team</dt>
          <dd>{entry.record.workspace.name}</dd>
        </div>
      </dl>

      <Link
        className={buttonVariants({ variant: "outline", size: "sm" })}
        href={backPath}
      >
        Back to the list
      </Link>
    </div>
  )
}
