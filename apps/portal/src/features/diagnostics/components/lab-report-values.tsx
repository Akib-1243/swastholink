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
import { icons } from "@swastholink/ui/icons"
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
      <Card>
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
            <ul className="divide-y divide-border">
              {results.map(({ record, content }) => (
                <li
                  key={record.id}
                  className="flex flex-wrap items-start justify-between gap-2 py-3 first:pt-0 last:pb-0"
                >
                  {content === null ? (
                    <>
                      <p className="font-medium">Measured value</p>
                      <p className="text-muted-foreground">Not available</p>
                    </>
                  ) : (
                    <>
                      <div className="min-w-0 space-y-1">
                        <p className="font-medium break-words">
                          {content.display}
                        </p>
                        {content.referenceRange ? (
                          <p className="text-sm text-muted-foreground">
                            Reference range: {content.referenceRange}
                          </p>
                        ) : null}
                      </div>
                      <div className="text-right">
                        <p className="font-medium break-words tabular-nums">
                          {formatObservationValue(content)}
                        </p>
                        {content.interpretation ? (
                          <p className="text-sm text-muted-foreground">
                            Lab flag: {content.interpretation}
                          </p>
                        ) : null}
                      </div>
                    </>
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
