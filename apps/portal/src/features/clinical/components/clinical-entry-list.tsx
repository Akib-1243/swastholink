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
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getClinicalEntries } from "../api/get-clinical-entries"
import { clinicalEntryListFields } from "../schemas/clinical-entry-list"
import type { ClinicalEntryKind } from "../schemas/clinical-entry-list"

const clinicalStatusLabels = {
  active: "Active",
  inactive: "Inactive",
  resolved: "Resolved",
} as const

const recordStatusLabels = {
  final: { label: "Final", variant: "default" },
  amended: { label: "Corrected", variant: "warning" },
  entered_in_error: { label: "Entered in error", variant: "destructive" },
} as const

const kindCopy = {
  condition: {
    title: "Conditions",
    empty: "No conditions recorded",
    emptyDescription:
      "No conditions have been recorded for you here. This does not mean that you have none.",
    icon: "activity" as const,
  },
  procedure: {
    title: "Procedures",
    empty: "No procedures recorded",
    emptyDescription:
      "No procedures have been recorded for you here. This does not mean that you have none.",
    icon: "clipboard" as const,
  },
  immunization: {
    title: "Immunizations",
    empty: "No immunizations recorded",
    emptyDescription:
      "No immunizations have been recorded for you here. This does not mean that you have none.",
    icon: "shield" as const,
  },
  care_plan: {
    title: "Care plans",
    empty: "No care plans recorded",
    emptyDescription:
      "No care plans have been recorded for you here. This does not mean that you have none.",
    icon: "clipboard" as const,
  },
}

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

/** Previous/next page links for the offset-paged clinical entries list. */
function EntryPager({
  label,
  basePath,
  page,
  hasPrev,
  hasNext,
}: {
  readonly label: string
  readonly basePath: string
  readonly page: number
  readonly hasPrev: boolean
  readonly hasNext: boolean
}) {
  if (!hasPrev && !hasNext) return null
  return (
    <nav
      aria-label={label}
      className="flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/20 px-4 py-3"
    >
      {hasPrev ? (
        <Link
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11"
          )}
          href={`${basePath}?page=${page - 1}`}
        >
          Previous
        </Link>
      ) : (
        <span />
      )}
      <span className="text-sm text-muted-foreground tabular-nums">
        Page {page}
      </span>
      {hasNext ? (
        <Link
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11"
          )}
          href={`${basePath}?page=${page + 1}`}
        >
          Next
        </Link>
      ) : (
        <span />
      )}
    </nav>
  )
}

export async function ClinicalEntryList({
  kind,
  page,
}: {
  readonly kind: ClinicalEntryKind
  readonly page: number
}) {
  const copy = kindCopy[kind]
  const result = await getClinicalEntries(kind, page).catch(() => null)
  const basePath = routesByKind[kind]

  if (result === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>{copy.title} could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
            href={page > 1 ? `${basePath}?page=${page}` : basePath}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  if (result.data.length === 0 && page > 1) {
    return (
      <EmptyState
        icon={copy.icon}
        title="Nothing on this page"
        description="There are no entries at this page number."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
            href={basePath}
          >
            Return to first page
          </Link>
        }
      />
    )
  }

  if (result.data.length === 0) {
    return (
      <EmptyState
        icon={copy.icon}
        title={copy.empty}
        description={copy.emptyDescription}
      />
    )
  }

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {result.data.map((item) => {
          const fields = clinicalEntryListFields(item)
          const isError = item.record.status === "entered_in_error"
          const source =
            item.record.source?.system ??
            (item.record.sourceKind === "external_system"
              ? "External system"
              : "Clinician")
          const recordStatus = recordStatusLabels[item.record.status]
          const Icon = icons[copy.icon]

          return (
            <li key={item.id}>
              <Card className="ui-feedback">
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 flex-1 space-y-2">
                    <CardTitle>
                      <h2
                        className={cn(
                          "text-base leading-snug font-semibold break-words",
                          isError && "line-through"
                        )}
                      >
                        {fields.title}
                      </h2>
                    </CardTitle>
                    <CardDescription className="flex flex-wrap items-center gap-x-2 gap-y-1">
                      <span>{formatTimestamp(item.record.eventAt)}</span>
                      <span aria-hidden="true">·</span>
                      <span>Source: {source}</span>
                    </CardDescription>
                    <div className="flex flex-wrap gap-2">
                      {isError || !fields.clinicalStatus ? null : (
                        <Badge
                          variant={
                            fields.clinicalStatus === "active"
                              ? "info"
                              : "outline"
                          }
                        >
                          {clinicalStatusLabels[fields.clinicalStatus]}
                        </Badge>
                      )}
                      {item.record.status === "final" ? null : (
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
                {(fields.onsetDate ||
                  fields.manufacturer ||
                  fields.goalText ||
                  fields.startsOn ||
                  ("note" in item && item.note)) && (
                  <CardContent className="grid gap-2 pt-4 sm:grid-cols-2">
                    {fields.onsetDate ? (
                      <p className="rounded-lg bg-muted/30 px-3 py-2 text-sm text-muted-foreground">
                        {`Started: ${fields.onsetDate}`}
                      </p>
                    ) : null}
                    {fields.manufacturer ? (
                      <p className="rounded-lg bg-muted/30 px-3 py-2 text-sm text-muted-foreground">
                        {`Manufacturer: ${fields.manufacturer}`}
                      </p>
                    ) : null}
                    {fields.goalText ? (
                      <p className="rounded-lg bg-muted/30 px-3 py-2 text-sm text-muted-foreground sm:col-span-2">
                        {fields.goalText}
                      </p>
                    ) : null}
                    {fields.startsOn ? (
                      <p className="rounded-lg bg-muted/30 px-3 py-2 text-sm text-muted-foreground">
                        {fields.endsOn
                          ? `${fields.startsOn} to ${fields.endsOn}`
                          : `From ${fields.startsOn}`}
                      </p>
                    ) : null}
                    {"note" in item && item.note ? (
                      <p className="rounded-lg bg-muted/30 px-3 py-2 text-sm text-muted-foreground sm:col-span-2">
                        {item.note}
                      </p>
                    ) : null}
                  </CardContent>
                )}
              </Card>
            </li>
          )
        })}
      </ul>
      <EntryPager
        label={`${copy.title} pages`}
        basePath={basePath}
        page={page}
        hasPrev={page > 1}
        hasNext={result.hasNext}
      />
    </div>
  )
}
