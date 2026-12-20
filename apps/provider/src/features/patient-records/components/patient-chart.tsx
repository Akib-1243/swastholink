"use client"

import { useQuery } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import Link from "next/link"
import { DetailList } from "@/components/shared/detail-list"
import { SectionCard } from "@/components/shared/section-card"
import { providerRequests } from "@/lib/api/provider-requests"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

/** Any JSON object a list returns. Fields are read defensively, never assumed. */
type Row = Record<string, unknown>

interface ListPage<T> {
  readonly data: readonly T[]
  readonly meta?: {
    readonly page: number
    readonly perPage: number
    readonly total: number
  }
}

export interface PatientIdentity {
  readonly id: string
  readonly displayName: string
  readonly birthDate: string | null
  readonly administrativeGender: string | null
  readonly access: "self" | "consented" | "connected"
  readonly version: number
}

export interface PatientIdentifier {
  readonly id: string
  readonly type: string
  readonly issuingCountry: string
  readonly last4: string
  readonly status: string
  readonly verifiedAt: string | null
  readonly verificationMethod: string | null
  readonly retiredAt: string | null
  readonly version: number
}

/* -------------------------------------------------------------------- api */

export const patientChartApi = {
  patient(id: string) {
    return providerRequests.get<PatientIdentity>(
      `${ROOT}/patients/${encodeURIComponent(id)}`
    )
  },
  identifiers(id: string) {
    return providerRequests.get<ListPage<PatientIdentifier>>(
      `${ROOT}/patients/${encodeURIComponent(id)}/identifiers`
    )
  },
  healthProfile(patientId: string) {
    return providerRequests.get<Row>(
      `${ROOT}/patients/${encodeURIComponent(patientId)}/health-profile`
    )
  },
  timeline(patientId: string) {
    return providerRequests.get<ListPage<Row>>(
      `${ROOT}/patients/${encodeURIComponent(patientId)}/health-timeline`,
      { query: { perPage: 50 } }
    )
  },
  passport(patientId: string) {
    return providerRequests.get<Row>(
      `${ROOT}/patients/${encodeURIComponent(patientId)}/health-passport`
    )
  },
  list(resource: string, workspaceId: string, patientId: string) {
    return providerRequests.get<ListPage<Row>>(`${ROOT}/${resource}`, {
      query: { workspaceId, patientId, perPage: 50 },
    })
  },
}

/* ---------------------------------------------------------------- helpers */

export function when(value: unknown): string {
  if (typeof value !== "string" || value.length === 0) {
    return "Not recorded"
  }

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

export function text(row: Row, ...keys: string[]): string {
  for (const key of keys) {
    const value = row[key]
    if (typeof value === "string" && value.trim().length > 0) {
      return value
    }
    if (typeof value === "number" || typeof value === "boolean") {
      return String(value)
    }
  }

  return ""
}

export function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "This could not be loaded."
}

function Loading({ label = "Loading…" }: { readonly label?: string }) {
  return <p className="text-sm text-muted-foreground">{label}</p>
}

function Failed({
  error,
  retry,
}: {
  readonly error: unknown
  readonly retry: () => void
}) {
  return (
    <div className="space-y-2">
      <p role="alert" className="text-sm text-destructive">
        {reasonFor(error)}
      </p>
      <Button variant="outline" onClick={retry}>
        Try again
      </Button>
    </div>
  )
}

const accessWords: Readonly<Record<PatientIdentity["access"], string>> = {
  self: "This is your own record",
  consented: "The patient gave you access",
  connected: "Connected only: the name is visible until the patient consents",
}

const tabs = [
  { key: "overview", label: "Overview", path: "" },
  { key: "profile", label: "Profile", path: "/profile" },
  { key: "health", label: "Health profile", path: "/health-profile" },
  { key: "timeline", label: "Timeline", path: "/timeline" },
  { key: "encounters", label: "Encounters", path: "/encounters" },
  { key: "prescriptions", label: "Prescriptions", path: "/prescriptions" },
  { key: "diagnostics", label: "Diagnostics", path: "/diagnostics" },
  { key: "documents", label: "Documents", path: "/documents" },
  { key: "care-plans", label: "Care plans", path: "/care-plans" },
  { key: "access", label: "Access", path: "/access" },
] as const

/** The name, the access level and the section links, shown above every chart page. */
export function PatientChartHeader({
  workspaceId,
  patientId,
  active,
}: {
  readonly workspaceId: string
  readonly patientId: string
  readonly active: (typeof tabs)[number]["key"]
}) {
  const patient = useQuery({
    queryKey: ["provider", "patient-chart", "patient", patientId],
    queryFn: () => patientChartApi.patient(patientId),
    enabled: patientId.length > 0,
  })

  const base = `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}`

  return (
    <div className="space-y-3 rounded-md border border-border bg-card p-5">
      <div className="flex flex-wrap items-baseline justify-between gap-2">
        <h2 className="text-lg font-semibold">
          {patient.isPending
            ? "Loading the patient…"
            : patient.isError
              ? "Patient could not be loaded"
              : patient.data.displayName}
        </h2>
        {patient.isSuccess ? (
          <p className="text-xs text-muted-foreground">
            {patient.data.birthDate === null
              ? "Birth date hidden"
              : `Born ${patient.data.birthDate}`}
            {patient.data.administrativeGender === null
              ? ""
              : ` · ${patient.data.administrativeGender}`}
            {" · "}
            {accessWords[patient.data.access]}
          </p>
        ) : null}
      </div>

      {patient.isError ? (
        <Failed error={patient.error} retry={() => void patient.refetch()} />
      ) : null}

      <nav className="flex flex-wrap gap-x-4 gap-y-2">
        {tabs.map((tab) => (
          <Link
            key={tab.key}
            href={base + tab.path}
            aria-current={tab.key === active ? "page" : undefined}
            className={
              tab.key === active
                ? "text-sm font-semibold text-primary"
                : "text-sm text-muted-foreground hover:text-primary hover:underline"
            }
          >
            {tab.label}
          </Link>
        ))}
      </nav>
    </div>
  )
}

/** A list of records of one kind, filtered to this patient. */
export function PatientRecordList({
  workspaceId,
  patientId,
  resource,
  title,
  description,
  emptyTitle,
  emptyDescription,
  primaryKeys,
  secondaryKeys,
}: {
  readonly workspaceId: string
  readonly patientId: string
  readonly resource: string
  readonly title: string
  readonly description?: string
  readonly emptyTitle: string
  readonly emptyDescription: string
  readonly primaryKeys: readonly string[]
  readonly secondaryKeys?: readonly string[]
}) {
  const rows = useQuery({
    queryKey: ["provider", "patient-chart", resource, workspaceId, patientId],
    queryFn: () => patientChartApi.list(resource, workspaceId, patientId),
    enabled: workspaceId.length > 0 && patientId.length > 0,
  })

  return (
    <SectionCard title={title} description={description}>
      {rows.isPending ? (
        <Loading />
      ) : rows.isError ? (
        <Failed error={rows.error} retry={() => void rows.refetch()} />
      ) : rows.data.data.length === 0 ? (
        <EmptyState
          icon="file-text"
          title={emptyTitle}
          description={emptyDescription}
        />
      ) : (
        <ul className="space-y-3">
          {rows.data.data.map((row, index) => {
            const id = text(row, "id")
            const primary = text(row, ...primaryKeys)
            const secondary =
              secondaryKeys === undefined ? "" : text(row, ...secondaryKeys)
            const record =
              typeof row.record === "object" && row.record !== null
                ? (row.record as Row)
                : undefined
            const at =
              record === undefined
                ? text(row, "createdAt", "eventAt")
                : text(record, "eventAt", "recordedAt")
            const status = text(row, "status", "clinicalStatus")

            return (
              <li
                key={id.length > 0 ? id : String(index)}
                className="rounded-md border border-border bg-card p-4"
              >
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                  <p className="text-sm font-semibold">
                    {primary.length > 0
                      ? primary
                      : resource.replaceAll("-", " ")}
                  </p>
                  <p className="text-xs text-muted-foreground">
                    {status.length > 0 ? `${status} · ` : ""}
                    {when(at)}
                  </p>
                </div>
                {secondary.length > 0 ? (
                  <p className="mt-1 text-xs text-muted-foreground">
                    {secondary}
                  </p>
                ) : null}
              </li>
            )
          })}
        </ul>
      )}
    </SectionCard>
  )
}

/** Identity, identifiers and how this provider reached the record. */
export function PatientProfilePanel({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId: string
}) {
  const patient = useQuery({
    queryKey: ["provider", "patient-chart", "patient", patientId],
    queryFn: () => patientChartApi.patient(patientId),
    enabled: patientId.length > 0,
  })
  const identifiers = useQuery({
    queryKey: ["provider", "patient-chart", "identifiers", patientId],
    queryFn: () => patientChartApi.identifiers(patientId),
    enabled: patientId.length > 0,
  })

  return (
    <div className="space-y-6">
      <SectionCard title="Identity">
        {patient.isPending ? (
          <Loading />
        ) : patient.isError ? (
          <Failed error={patient.error} retry={() => void patient.refetch()} />
        ) : (
          <DetailList
            items={[
              { label: "Name", value: patient.data.displayName },
              {
                label: "Birth date",
                value: patient.data.birthDate ?? "Hidden without consent",
              },
              {
                label: "Gender",
                value:
                  patient.data.administrativeGender ?? "Hidden without consent",
              },
              { label: "Access", value: accessWords[patient.data.access] },
              { label: "Record version", value: String(patient.data.version) },
            ]}
          />
        )}
      </SectionCard>

      <SectionCard
        title="Identifiers"
        description="Shown masked to the last four digits. A full value is revealed only by the patient."
      >
        {identifiers.isPending ? (
          <Loading />
        ) : identifiers.isError ? (
          <Failed
            error={identifiers.error}
            retry={() => void identifiers.refetch()}
          />
        ) : identifiers.data.data.length === 0 ? (
          <EmptyState
            icon="clipboard-check"
            title="No identifiers recorded"
            description="A national ID, birth registration or hospital number will be listed here."
          />
        ) : (
          <ul className="space-y-3">
            {identifiers.data.data.map((identifier) => (
              <li
                key={identifier.id}
                className="rounded-md border border-border bg-card p-4"
              >
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                  <p className="text-sm font-semibold">
                    {identifier.type.replaceAll("_", " ")} · ••••{" "}
                    {identifier.last4}
                  </p>
                  <p className="text-xs text-muted-foreground">
                    {identifier.status}
                    {identifier.verifiedAt === null
                      ? ""
                      : ` · verified ${when(identifier.verifiedAt)}`}
                  </p>
                </div>
                <p className="mt-1 text-xs text-muted-foreground">
                  Issued by {identifier.issuingCountry}
                  {identifier.verificationMethod === null
                    ? ""
                    : ` · by ${identifier.verificationMethod.replaceAll("_", " ")}`}
                </p>
              </li>
            ))}
          </ul>
        )}
      </SectionCard>

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="encounters"
        title="Recent encounters"
        description="The visits documented for this patient."
        emptyTitle="No encounters yet"
        emptyDescription="A visit started from an appointment will be listed here."
        primaryKeys={["encounterType"]}
        secondaryKeys={["status"]}
      />
    </div>
  )
}

/** The patient's health profile, conditions and allergies together. */
export function PatientHealthPanel({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId: string
}) {
  const profile = useQuery({
    queryKey: ["provider", "patient-chart", "health-profile", patientId],
    queryFn: () => patientChartApi.healthProfile(patientId),
    enabled: patientId.length > 0,
  })

  return (
    <div className="space-y-6">
      <SectionCard
        title="Health profile"
        description="What the patient keeps about their own health."
      >
        {profile.isPending ? (
          <Loading />
        ) : profile.isError ? (
          <Failed error={profile.error} retry={() => void profile.refetch()} />
        ) : Object.keys(profile.data).length === 0 ? (
          <EmptyState
            icon="activity"
            title="No health profile yet"
            description="The patient fills this in from their own portal."
          />
        ) : (
          <DetailList
            items={Object.entries(profile.data)
              .filter(
                ([, value]) => typeof value !== "object" || value === null
              )
              .slice(0, 20)
              .map(([key, value]) => ({
                label: key.replaceAll("_", " ").replace(/([A-Z])/g, " $1"),
                value:
                  value === null || value === undefined
                    ? "Not set"
                    : String(value),
              }))}
          />
        )}
      </SectionCard>

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="clinical/conditions"
        title="Conditions"
        description="Long-term problems, with their onset and status."
        emptyTitle="No conditions recorded"
        emptyDescription="A condition recorded for this patient will be listed here."
        primaryKeys={["display", "code"]}
        secondaryKeys={["clinicalStatus"]}
      />

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="allergies"
        title="Allergies"
        description="Patient-level, not tied to one visit."
        emptyTitle="No allergies recorded"
        emptyDescription="An allergy recorded for this patient will be listed here."
        primaryKeys={["substance"]}
        secondaryKeys={["reaction", "criticality"]}
      />

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="observations"
        title="Observations"
        description="Vital signs and measured values."
        emptyTitle="No observations recorded"
        emptyDescription="A measurement recorded for this patient will be listed here."
        primaryKeys={["display"]}
        secondaryKeys={["value", "unit"]}
      />
    </div>
  )
}

/** The health timeline the patient's own record produces. */
export function PatientTimelinePanel({
  patientId,
}: {
  readonly patientId: string
}) {
  const timeline = useQuery({
    queryKey: ["provider", "patient-chart", "timeline", patientId],
    queryFn: () => patientChartApi.timeline(patientId),
    enabled: patientId.length > 0,
  })

  return (
    <SectionCard
      title="Timeline"
      description="Care events and record changes, newest first."
    >
      {timeline.isPending ? (
        <Loading />
      ) : timeline.isError ? (
        <Failed error={timeline.error} retry={() => void timeline.refetch()} />
      ) : timeline.data.data.length === 0 ? (
        <EmptyState
          icon="file-text"
          title="Nothing on the timeline yet"
          description="A visit, prescription or test result adds an entry here."
        />
      ) : (
        <ol className="space-y-3">
          {timeline.data.data.map((row, index) => {
            const title = text(
              row,
              "title",
              "display",
              "summary",
              "recordKind",
              "kind"
            )

            return (
              <li
                key={text(row, "id") || String(index)}
                className="rounded-md border border-border bg-card p-4"
              >
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                  <p className="text-sm font-semibold">
                    {title.length > 0
                      ? title.replaceAll("_", " ")
                      : "Record event"}
                  </p>
                  <p className="text-xs text-muted-foreground">
                    {when(
                      text(row, "eventAt", "occurredAt", "createdAt", "at")
                    )}
                  </p>
                </div>
                {text(row, "description", "detail", "body").length > 0 ? (
                  <p className="mt-1 text-sm">
                    {text(row, "description", "detail", "body")}
                  </p>
                ) : null}
              </li>
            )
          })}
        </ol>
      )}
    </SectionCard>
  )
}

/** Who may open this record, and the limit of a connection without consent. */
export function PatientAccessPanel({
  patientId,
}: {
  readonly patientId: string
}) {
  const patient = useQuery({
    queryKey: ["provider", "patient-chart", "patient", patientId],
    queryFn: () => patientChartApi.patient(patientId),
    enabled: patientId.length > 0,
  })

  return (
    <SectionCard
      title="Access"
      description="Laravel decides every read. This page only explains the answer it gave."
    >
      {patient.isPending ? (
        <Loading />
      ) : patient.isError ? (
        <Failed error={patient.error} retry={() => void patient.refetch()} />
      ) : (
        <div className="space-y-3 text-sm">
          <p className="font-semibold">{accessWords[patient.data.access]}</p>
          <p className="text-muted-foreground">
            {patient.data.access === "connected"
              ? "A connection alone opens nothing. Ask the patient to grant consent from their portal, or record a treatment relationship where the rule allows it."
              : patient.data.access === "consented"
                ? "Every read is logged against the patient's record. Remove the consent and the next request is refused."
                : "You are reading your own record."}
          </p>
          <p className="text-muted-foreground">
            Break-glass access exists but is switched off in this environment
            until the emergency policy is approved.
          </p>
        </div>
      )}
    </SectionCard>
  )
}

/** The hub: what this patient has, in one screen. */
export function PatientOverview({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId: string
}) {
  return (
    <div className="space-y-6">
      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="encounters"
        title="Encounters"
        description="Every documented visit."
        emptyTitle="No encounters yet"
        emptyDescription="Start a visit from an appointment to open one."
        primaryKeys={["encounterType"]}
        secondaryKeys={["status"]}
      />

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="diagnoses"
        title="Diagnoses"
        emptyTitle="No diagnoses yet"
        emptyDescription="A diagnosis recorded in an encounter will be listed here."
        primaryKeys={["display", "code"]}
        secondaryKeys={["clinicalStatus", "codingSystem"]}
      />

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="prescriptions"
        title="Prescriptions"
        emptyTitle="No prescriptions yet"
        emptyDescription="A prescription signed for this patient will be listed here."
        primaryKeys={["medication"]}
        secondaryKeys={["instructions"]}
      />

      <PatientRecordList
        workspaceId={workspaceId}
        patientId={patientId}
        resource="diagnostic-orders"
        title="Test orders"
        emptyTitle="No orders yet"
        emptyDescription="A test ordered for this patient will be listed here."
        primaryKeys={["testName"]}
        secondaryKeys={["priority", "status"]}
      />
    </div>
  )
}
