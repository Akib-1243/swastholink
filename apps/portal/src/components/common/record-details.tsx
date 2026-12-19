import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type * as React from "react"

export interface RecordField {
  readonly label: string
  readonly value: React.ReactNode
}

/** One record's fields as a labelled grid. Empty values show a dash. */
export function RecordDetails({
  title,
  fields,
  children,
}: {
  readonly title: string
  readonly fields: readonly RecordField[]
  readonly children?: React.ReactNode
}) {
  return (
    <Card>
      <CardHeader>
        <CardTitle>{title}</CardTitle>
      </CardHeader>
      <CardContent className="space-y-6">
        <dl className="grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
          {fields.map((field) => (
            <div key={field.label} className="min-w-0 space-y-1">
              <dt className="text-sm text-muted-foreground">{field.label}</dt>
              <dd className="break-words">
                {field.value === null ||
                field.value === undefined ||
                field.value === "" ? (
                  <>
                    <span aria-hidden="true">—</span>
                    <span className="sr-only">Not recorded</span>
                  </>
                ) : (
                  field.value
                )}
              </dd>
            </div>
          ))}
        </dl>
        {children}
      </CardContent>
    </Card>
  )
}
