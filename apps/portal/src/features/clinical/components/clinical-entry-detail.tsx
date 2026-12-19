import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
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

const routesByKind: Record<ClinicalEntryKind, string> = {
  condition: routes.health.conditions,
  procedure: routes.health.procedures,
  immunization: routes.health.immunizations,
  care_plan: routes.health.carePlans,
}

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
  const backPath = routesByKind[kind]

  if (entry === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This entry could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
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
      <Link
        className={cn(
          buttonVariants({ variant: "outline", size: "sm" }),
          "min-h-11"
        )}
        href={backPath}
      >
        Back to the list
      </Link>

      <Card
        size="sm"
        className="border border-border/70 bg-card/90 shadow-sm"
      >
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
            <icons.clipboard className="size-5" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-3">
            <CardTitle>
              <h2
                className={cn(
                  "break-words text-lg font-semibold leading-snug",
                  isError && "line-through"
                )}
              >
                {fields.title}
              </h2>
            </CardTitle>
            <CardDescription className="flex flex-wrap items-center gap-x-3 gap-y-1">
              <span>{formatTimestamp(entry.record.eventAt)}</span>
              <span>Source: {source}</span>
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
              <p className="text-sm text-destructive">
                Kept for history only. Do not rely on this entry.
              </p>
            ) : null}
          </div>
        </CardHeader>
      </Card>

      <Card className="border border-border/70 bg-card/90 shadow-sm">
        <CardHeader>
          <CardTitle>
            <h2>Plan details</h2>
          </CardTitle>
          <CardDescription>Details recorded for this care plan.</CardDescription>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 sm:grid-cols-2">
            {fields.onsetDate ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
                <dt className="text-sm text-muted-foreground">Started</dt>
                <dd className="break-words font-medium">{fields.onsetDate}</dd>
              </div>
            ) : null}
            {fields.startsOn ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
                <dt className="text-sm text-muted-foreground">Period</dt>
                <dd className="break-words font-medium">
                  {fields.endsOn
                    ? `${fields.startsOn} to ${fields.endsOn}`
                    : `From ${fields.startsOn}`}
                </dd>
              </div>
            ) : null}
            {fields.goalText ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4 sm:col-span-2">
                <dt className="text-sm text-muted-foreground">Goal</dt>
                <dd className="break-words font-medium">{fields.goalText}</dd>
              </div>
            ) : null}
            {fields.note ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4 sm:col-span-2">
                <dt className="text-sm text-muted-foreground">Note</dt>
                <dd className="break-words font-medium">{fields.note}</dd>
              </div>
            ) : null}
            {fields.manufacturer ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
                <dt className="text-sm text-muted-foreground">
                  Manufacturer
                </dt>
                <dd className="break-words font-medium">
                  {fields.manufacturer}
                </dd>
              </div>
            ) : null}
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Care team</dt>
              <dd className="break-words font-medium">
                {entry.record.workspace.name}
              </dd>
            </div>
          </dl>
        </CardContent>
      </Card>
    </div>
  )
}
