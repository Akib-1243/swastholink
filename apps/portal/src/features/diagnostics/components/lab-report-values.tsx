import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Badge } from "@swastholink/ui/components/badge"
import { RangeBar } from "@swastholink/ui/components/range-bar"
import { icons } from "@swastholink/ui/icons"
import {
  parseReferenceRange,
  resultLevel,
  resultLevelBadge,
} from "@/components/common/reference-range"
import type { LabReportDetailData } from "../schemas/lab-report-detail"
import { formatObservationValue } from "../utils/format-observation-value"

export function LabReportValues({
  observationIds,
  results,
}: {
  readonly observationIds: LabReportDetailData["observationIds"]
  readonly results: LabReportDetailData["results"]
}) {
  const listedCount = observationIds.length
  const returnedCount = results.length

  return (
    <div className="space-y-4">
      {returnedCount < listedCount ? (
        <Alert variant="warning">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Some measured values are not shown</AlertTitle>
          <AlertDescription>
            This report lists {listedCount} measured values, but only{" "}
            {returnedCount} {returnedCount === 1 ? "is" : "are"} available to
            view.
          </AlertDescription>
        </Alert>
      ) : null}
      <Card className="border border-border/70 bg-card/90 shadow-sm">
        <CardHeader>
          <CardTitle>
            <h2>Measured values</h2>
          </CardTitle>
          <CardDescription>
            {returnedCount === 0
              ? "No measured values are available to view."
              : `${returnedCount} measured ${
                  returnedCount === 1 ? "value" : "values"
                } shown.`}
          </CardDescription>
        </CardHeader>
        {returnedCount > 0 ? (
          <CardContent>
            <ul className="grid gap-3">
              {results.map(({ record, content }) => (
                <li
                  key={record.id}
                  className="rounded-xl border border-border/70 bg-muted/30 p-4"
                >
                  {content === null ? (
                    <div className="flex justify-between gap-3">
                      <p className="font-medium">Measured value</p>
                      <p className="text-muted-foreground">Not available</p>
                    </div>
                  ) : (
                    <ResultRow content={content} />
                  )}
                </li>
              ))}
            </ul>
          </CardContent>
        ) : null}
      </Card>
    </div>
  )
}

type Content = NonNullable<LabReportDetailData["results"][number]["content"]>

/** One value: its name, the number, whether it is normal, and where it sits in the range. */
function ResultRow({ content }: { readonly content: Content }) {
  const range = parseReferenceRange(content.referenceRange)
  const number =
    content.valueKind === "numeric" && typeof content.value === "string"
      ? Number(content.value)
      : null
  const numeric = number !== null && Number.isFinite(number) ? number : null
  const level = resultLevel(content.interpretation, numeric, range)
  const badge = level ? resultLevelBadge[level] : null

  return (
    <div className="grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(10rem,16rem)] sm:items-center">
      <div className="min-w-0 space-y-1">
        <p className="font-medium break-words">{content.display}</p>
        <p className="flex flex-wrap items-center gap-2">
          <span className="text-lg font-semibold tabular-nums">
            {formatObservationValue(content)}
          </span>
          {badge ? <Badge variant={badge.variant}>{badge.label}</Badge> : null}
        </p>
        {content.referenceRange ? (
          <p className="text-sm text-muted-foreground">
            Normal range: {content.referenceRange}
          </p>
        ) : null}
      </div>
      {range && numeric !== null ? (
        <RangeBar value={numeric} low={range.low} high={range.high} />
      ) : null}
    </div>
  )
}
