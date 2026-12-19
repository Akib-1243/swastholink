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
import { getHealthRecord } from "../api/get-health-record"
import {
  amendmentReasonLabels,
  formatPreviousContent,
  formatRecordTimestamp,
  recordKindLabels,
  recordStatusDisplay,
} from "../utils/record-display"

/** One labelled fact: a small muted label over its value. */
function Fact({
  label,
  children,
  tone = "default",
}: {
  readonly label: string
  readonly children: React.ReactNode
  readonly tone?: "default" | "card"
}) {
  return (
    <div
      className={cn(
        "min-w-0 space-y-1 rounded-xl border border-border/70 p-4",
        tone === "default" ? "bg-muted/30" : "bg-card"
      )}
    >
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

function SectionCard({
  title,
  description,
  children,
}: {
  readonly title: string
  readonly description?: string
  readonly children: React.ReactNode
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle>
          <h2>{title}</h2>
        </CardTitle>
        {description ? <CardDescription>{description}</CardDescription> : null}
      </CardHeader>
      <CardContent>{children}</CardContent>
    </Card>
  )
}

export async function HealthRecordDetails({
  recordId,
}: {
  readonly recordId: string
}) {
  const outcome = await getHealthRecord(recordId)

  if (outcome.status === "not_found") {
    return (
      <EmptyState
        icon="file-text"
        title="Record not found"
        description="This health record could not be found in your records."
        action={
          <Link
            href={routes.health.records}
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
          >
            Back to records
          </Link>
        }
      />
    )
  }

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This record could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <div className="flex flex-wrap gap-2">
            <Link
              href={routes.health.record(recordId)}
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
            >
              Try again
            </Link>
            <Link
              href={routes.health.records}
              className={cn(
                buttonVariants({ variant: "ghost", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
            >
              Back to records
            </Link>
          </div>
        </AlertDescription>
      </Alert>
    )
  }

  const { record } = outcome
  const statusInfo = recordStatusDisplay[record.status]
  const BackIcon = icons["arrow-left"]

  const details = [
    { label: "Event date", value: formatRecordTimestamp(record.eventAt) },
    {
      label: "Recorded date",
      value: formatRecordTimestamp(record.recordedAt),
    },
    { label: "Status", value: statusInfo.label },
    {
      label: "Source type",
      value:
        record.sourceKind === "external_system"
          ? "External system"
          : "Clinician",
    },
    { label: "Workspace", value: record.workspace.name ?? "Not available" },
    { label: "Recorded by", value: record.author?.name ?? "Not available" },
    { label: "Version", value: `Version ${record.version}` },
    {
      label: "Clinical entry",
      value: record.hasContent ? "Recorded" : "Not yet attached",
    },
  ]

  const sourceDetails =
    record.source === null
      ? []
      : [
          {
            label: "External system",
            value: record.source.system ?? "Not available",
          },
          { label: "Resource type", value: record.source.resourceType },
          { label: "External ID", value: record.source.externalId },
          {
            label: "Imported date",
            value: formatRecordTimestamp(record.source.importedAt),
          },
        ]

  return (
    <div className="space-y-6">
      <div>
        <Link
          href={routes.health.records}
          className={cn(
            buttonVariants({ variant: "ghost", size: "sm" }),
            "min-h-11 sm:min-h-8"
          )}
        >
          <BackIcon aria-hidden="true" />
          <span>Back to records</span>
        </Link>
      </div>

      {record.status === "entered_in_error" ? (
        <Alert variant="destructive">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Entered in error</AlertTitle>
          <AlertDescription>
            This record was marked as entered in error. It is kept for history
            and should not be relied on.
          </AlertDescription>
        </Alert>
      ) : null}

      {record.status === "amended" ? (
        <Alert variant="warning">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Corrected record</AlertTitle>
          <AlertDescription>
            This record has been corrected since it was first recorded. Earlier
            values are preserved in the correction history below.
          </AlertDescription>
        </Alert>
      ) : null}

      <Card>
        <CardHeader className="flex flex-row flex-wrap items-start justify-between gap-3">
          <div className="min-w-0 space-y-1">
            <CardTitle>
              <h2 className="text-xl">{recordKindLabels[record.recordKind]}</h2>
            </CardTitle>
            <CardDescription>
              Record summary, source and current status.
            </CardDescription>
          </div>
          <Badge variant={statusInfo.badgeVariant}>{statusInfo.label}</Badge>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 sm:grid-cols-2">
            {[...details, ...sourceDetails].map(({ label, value }) => (
              <Fact key={label} label={label}>
                {value}
              </Fact>
            ))}
          </dl>
        </CardContent>
      </Card>

      <SectionCard
        title="Corrections"
        description="Original records are never overwritten; each correction keeps what was recorded before."
      >
        {record.amendments.length === 0 ? (
          <p className="rounded-xl border border-dashed border-border bg-muted/20 p-5 text-sm text-muted-foreground">
            No corrections have been recorded for this entry.
          </p>
        ) : (
          <ol className="space-y-4">
            {record.amendments.map((amendment, index) => {
              const previousStatus =
                recordStatusDisplay[amendment.previousStatus]
              const previousFields = formatPreviousContent(
                amendment.previousContent
              )

              return (
                <li
                  key={`${amendment.amendedAt}-${index}`}
                  className="space-y-4 rounded-2xl border border-border bg-muted/20 p-4 sm:p-5"
                >
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <p className="font-medium break-words">
                      {amendmentReasonLabels[amendment.reasonCode]}
                    </p>
                    <Badge variant={previousStatus.badgeVariant}>
                      Previously {previousStatus.label}
                    </Badge>
                  </div>

                  <dl className="grid gap-3 text-sm sm:grid-cols-2">
                    <Fact label="Corrected on" tone="card">
                      {formatRecordTimestamp(amendment.amendedAt)}
                    </Fact>
                    <Fact label="Corrected by" tone="card">
                      {amendment.amendedBy ?? "Not available"}
                    </Fact>
                    <Fact label="Previous event date" tone="card">
                      {formatRecordTimestamp(amendment.previousEventAt)}
                    </Fact>
                  </dl>

                  {previousFields.length > 0 ? (
                    <div className="space-y-3 border-t border-border pt-4">
                      <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                        Previous recorded details
                      </p>
                      <dl className="grid gap-3 text-sm sm:grid-cols-2">
                        {previousFields.map(({ label, value }) => (
                          <Fact key={label} label={label} tone="card">
                            {value}
                          </Fact>
                        ))}
                      </dl>
                    </div>
                  ) : null}
                </li>
              )
            })}
          </ol>
        )}
      </SectionCard>
    </div>
  )
}
