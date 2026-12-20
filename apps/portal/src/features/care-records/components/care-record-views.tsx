import { StatusBadge } from "@/components/common/status-badge"
import {
  formatDate,
  formatDateTime,
  humanize,
} from "@/components/common/format"
import type { RecordColumn } from "@/components/common/record-table"
import type { RecordField } from "@/components/common/record-details"
import type { IconName } from "@swastholink/ui/icons"
import type { CareRecordKind, CareRecordRow } from "../types/care-record"

const text = (value: unknown) =>
  typeof value === "string" || typeof value === "number" ? String(value) : null

const when = (row: CareRecordRow) =>
  formatDate(text(row.eventAt) ?? text(row.createdAt))

/** A measured value with its unit, for example "120 mmHg". */
export function observationValue(row: CareRecordRow) {
  const value = row.value
  const shown =
    value && typeof value === "object"
      ? JSON.stringify(value)
      : (text(value) ?? text(row.valueCode))
  return shown ? [shown, text(row.unit)].filter(Boolean).join(" ") : null
}

export interface CareRecordView {
  readonly title: string
  readonly name: (row: CareRecordRow) => string
  readonly columns: readonly RecordColumn<CareRecordRow>[]
  readonly fields: (row: CareRecordRow) => readonly RecordField[]
  readonly empty: { icon: IconName; title: string; description: string }
}

const statusColumn: RecordColumn<CareRecordRow> = {
  header: "Status",
  cell: (row) => <StatusBadge status={text(row.status)} />,
}

/** How each kind is listed and shown. */
export const careRecordViews: Record<CareRecordKind, CareRecordView> = {
  vitals: {
    title: "Measurement",
    name: (row) => text(row.display) ?? text(row.code) ?? "Measurement",
    columns: [
      {
        header: "Measurement",
        cell: (row) => text(row.display) ?? text(row.code) ?? "Measurement",
      },
      { header: "Value", cell: (row) => observationValue(row) ?? "—" },
      {
        header: "Interpretation",
        cell: (row) => humanize(text(row.interpretation)) ?? "—",
      },
      { header: "Taken", cell: (row) => when(row) ?? "—" },
    ],
    fields: (row) => [
      { label: "Measurement", value: text(row.display) ?? text(row.code) },
      { label: "Value", value: observationValue(row) },
      { label: "Reference range", value: text(row.referenceRange) },
      { label: "Interpretation", value: humanize(text(row.interpretation)) },
      { label: "Taken", value: formatDateTime(text(row.eventAt)) },
    ],
    empty: {
      icon: "thermometer",
      title: "No measurements yet",
      description:
        "Blood pressure, pulse and other readings your care team records will appear here.",
    },
  },
  laboratory: {
    title: "Test",
    name: (row) => text(row.testName) ?? "Test",
    columns: [
      { header: "Test", cell: (row) => text(row.testName) ?? "Test" },
      {
        header: "Progress",
        cell: (row) => <LabProgress status={text(row.status)} />,
      },
      {
        header: "Ordered",
        cell: (row) => formatDate(text(row.createdAt)) ?? "—",
      },
    ],
    fields: (row) => [
      { label: "Test", value: text(row.testName) },
      { label: "Progress", value: <LabProgress status={text(row.status)} /> },
      { label: "Ordered", value: formatDateTime(text(row.createdAt)) },
    ],
    empty: {
      icon: "microscope",
      title: "No tests in progress",
      description:
        "When a doctor orders a test, you can follow it here until the report is ready.",
    },
  },
  imaging: {
    title: "Imaging study",
    name: (row) =>
      [humanize(text(row.modality)), text(row.bodySite)]
        .filter(Boolean)
        .join(" · ") || "Imaging study",
    columns: [
      {
        header: "Study",
        cell: (row) =>
          [humanize(text(row.modality)), text(row.bodySite)]
            .filter(Boolean)
            .join(" · ") || "Imaging study",
      },
      statusColumn,
      {
        header: "Performed",
        cell: (row) => formatDate(text(row.performedAt)) ?? "—",
      },
    ],
    fields: (row) => [
      { label: "Kind", value: humanize(text(row.modality)) },
      { label: "Body site", value: text(row.bodySite) },
      { label: "Status", value: <StatusBadge status={text(row.status)} /> },
      { label: "Performed", value: formatDateTime(text(row.performedAt)) },
    ],
    empty: {
      icon: "scan",
      title: "No imaging yet",
      description:
        "X-rays, ultrasounds and scans appear here once they are done.",
    },
  },
  medications: {
    title: "Medicine",
    name: (row) => text(row.medicationName) ?? "Medicine",
    columns: [
      {
        header: "Medicine",
        cell: (row) => text(row.medicationName) ?? "Medicine",
      },
      { header: "Dose", cell: (row) => text(row.doseText) ?? "—" },
      statusColumn,
      { header: "Due", cell: (row) => formatDateTime(text(row.dueAt)) ?? "—" },
    ],
    fields: (row) => [
      { label: "Medicine", value: text(row.medicationName) },
      { label: "Dose", value: text(row.doseText) },
      { label: "Status", value: <StatusBadge status={text(row.status)} /> },
      { label: "Due", value: formatDateTime(text(row.dueAt)) },
      { label: "Confirmed", value: formatDateTime(text(row.confirmedAt)) },
    ],
    empty: {
      icon: "pill",
      title: "No medicine reminders",
      description:
        "When your care team sets up medicine reminders, each dose appears here.",
    },
  },
  documents: {
    title: "Document",
    name: (row) => text(row.title) ?? "Document",
    columns: [
      { header: "Document", cell: (row) => text(row.title) ?? "Document" },
      {
        header: "Kind",
        cell: (row) => humanize(text(row.documentType)) ?? "—",
      },
      {
        header: "Date",
        cell: (row) =>
          formatDate(text(row.capturedOn) ?? text(row.eventAt)) ?? "—",
      },
    ],
    fields: (row) => [
      { label: "Title", value: text(row.title) },
      { label: "Kind", value: humanize(text(row.documentType)) },
      {
        label: "Date",
        value: formatDate(text(row.capturedOn) ?? text(row.eventAt)),
      },
      {
        label: "Record status",
        value: <StatusBadge status={text(row.recordStatus)} />,
      },
    ],
    empty: {
      icon: "file",
      title: "No clinical documents",
      description:
        "Letters, summaries and reports your care team files appear here.",
    },
  },
}

const labSteps = ["queued", "running", "awaiting_review", "done"] as const
const labStepLabel = ["Received", "Testing", "Doctor review", "Ready"] as const

/** Which of the four lab steps a test has reached. */
function LabProgress({ status }: { readonly status: string | null }) {
  if (status === "cancelled") return <StatusBadge status="cancelled" />
  const reached = Math.max(
    0,
    labSteps.indexOf((status ?? "queued") as (typeof labSteps)[number])
  )
  return (
    <span className="inline-flex min-w-40 flex-col gap-1">
      <span className="flex gap-1" aria-hidden="true">
        {labSteps.map((step, index) => (
          <span
            key={step}
            className={
              index <= reached
                ? "h-1.5 flex-1 rounded-full bg-primary"
                : "h-1.5 flex-1 rounded-full bg-muted"
            }
          />
        ))}
      </span>
      <span className="text-xs text-muted-foreground">
        {labStepLabel[reached]}
      </span>
    </span>
  )
}
