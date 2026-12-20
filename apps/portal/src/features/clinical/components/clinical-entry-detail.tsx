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

/** One labelled fact from the entry, as a muted tile. */
function Fact({
  label,
  children,
  wide = false,
}: {
  readonly label: string
  readonly children: React.ReactNode
  readonly wide?: boolean
}) {
  return (
    <div
      className={cn(
        "min-w-0 space-y-1 rounded-2xl bg-muted/30 p-4",
        wide && "sm:col-span-2"
      )}
    >
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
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
  const BackIcon = icons["arrow-left"]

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
      : (entry.record.author?.name ?? "Clinician"))

  return (
    <div className="space-y-4">
      <Link
        className={cn(
          buttonVariants({ variant: "ghost", size: "sm" }),
          "min-h-11"
        )}
        href={backPath}
      >
        <BackIcon aria-hidden="true" />
        Back to the list
      </Link>

      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.clipboard className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <CardTitle>
              <h2
                className={cn(
                  "text-xl leading-snug font-semibold break-words",
                  isError && "line-through"
                )}
              >
                {fields.title}
              </h2>
            </CardTitle>
            <CardDescription className="flex flex-wrap items-center gap-x-2 gap-y-1">
              <span>{formatTimestamp(entry.record.eventAt)}</span>
              <span aria-hidden="true">·</span>
              <span>Source: {source}</span>
            </CardDescription>
            <div className="flex flex-wrap gap-2 pt-1">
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
                <Badge variant={recordStatus.variant}>
                  {recordStatus.label}
                </Badge>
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

      <Card>
        <CardHeader>
          <CardTitle>
            <h2>Plan details</h2>
          </CardTitle>
          <CardDescription>
            Details recorded for this care plan.
          </CardDescription>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 sm:grid-cols-2">
            {fields.onsetDate ? (
              <Fact label="Started">{fields.onsetDate}</Fact>
            ) : null}
            {fields.startsOn ? (
              <Fact label="Period">
                {fields.endsOn
                  ? `${fields.startsOn} to ${fields.endsOn}`
                  : `From ${fields.startsOn}`}
              </Fact>
            ) : null}
            {fields.goalText ? (
              <Fact label="Goal" wide>
                {fields.goalText}
              </Fact>
            ) : null}
            {fields.note ? (
              <Fact label="Note" wide>
                {fields.note}
              </Fact>
            ) : null}
            {fields.manufacturer ? (
              <Fact label="Manufacturer">{fields.manufacturer}</Fact>
            ) : null}
            <Fact label="Care team">{entry.record.workspace.name}</Fact>
          </dl>
        </CardContent>
      </Card>
    </div>
  )
}
