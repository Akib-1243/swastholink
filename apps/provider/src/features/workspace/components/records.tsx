"use client"
import { NativeSelect } from "@swastholink/ui/components/native-select"
import { Button } from "@swastholink/ui/components/button"

import Link from "next/link"
import { useState, type ReactNode } from "react"
import { useParams } from "next/navigation"
import {
  Field,
  List,
  Panel,
  PatientLink,
  PatientPicker,
  Read,
  type Page,
  Save,
  card,
  link,
  moment,
  useScope,
} from "./care"

export function Expand({
  label,
  children,
}: {
  label: string
  children: ReactNode
}) {
  const [open, setOpen] = useState(false)
  return (
    <details
      className={card}
      onToggle={(event) => setOpen(event.currentTarget.open)}
    >
      <summary className={"cursor-pointer " + link}>{label}</summary>
      {open && children}
    </details>
  )
}
const names = {
  encounters: "Encounters",
  "clinical-notes": "Clinical notes",
  diagnoses: "Diagnoses",
  allergies: "Allergies",
  observations: "Observations",
  prescriptions: "Prescriptions",
  "diagnostic-results": "Diagnostic results",
}
type Kind = keyof typeof names
export type RecordInfo = {
  id: string
  patientId: string
  eventAt: string
  version: number
  status: string
  recordKind: string
  author?: { name: string }
}
type Entry = {
  id: string
  record: RecordInfo
  status?: string
  results?: {
    record: RecordInfo
    content: {
      id: string
      display: string
      value: string | boolean | number
      unit?: string
    } | null
  }[]
  observationIds?: string[]
  cancelled?: boolean
} & Partial<
  Record<
    | "encounterType"
    | "body"
    | "display"
    | "clinicalStatus"
    | "substance"
    | "reaction"
    | "valueKind"
    | "unit"
    | "unitCode"
    | "title"
    | "reportStatus"
    | "conclusion"
    | "medication"
    | "instructions"
    | "endedAt",
    string
  >
> & { encounterId?: string | null; value?: string | boolean | number }
function Fields({ kind, row }: { kind: Kind; row?: Entry }) {
  const status = (
    <Field
      name="clinicalStatus"
      label="Clinical status"
      options={["active", "inactive", "resolved"]}
      value={row?.clinicalStatus}
    />
  )
  const encounter = (
    <Field
      name="encounterId"
      label="Encounter ID (optional)"
      optional
      value={row?.encounterId ?? undefined}
    />
  )
  switch (kind) {
    case "encounters":
      return (
        <Field
          name="encounterType"
          label="Visit type"
          options={[
            "outpatient",
            "inpatient",
            "emergency",
            "teleconsultation",
            "home_visit",
          ]}
          value={row?.encounterType}
        />
      )
    case "clinical-notes":
      return (
        <>
          <Field
            name="body"
            label="Clinical note"
            type="textarea"
            value={row?.body}
          />
          {encounter}
        </>
      )
    case "diagnoses":
      return (
        <>
          <Field name="display" label="Diagnosis" value={row?.display} />
          {status}
          {encounter}
        </>
      )
    case "allergies":
      return (
        <>
          <Field name="substance" label="Substance" value={row?.substance} />
          <Field
            name="reaction"
            label="Reaction (optional)"
            optional
            value={row?.reaction}
          />
          {status}
        </>
      )
    case "observations":
      return (
        <>
          <Field name="display" label="Observation" value={row?.display} />
          <Field
            name="valueKind"
            label="Value type"
            options={["text", "numeric", "boolean"]}
            value={row?.valueKind}
          />
          <Field
            name="value"
            label="Value (true or false for boolean)"
            value={String(row?.value ?? "")}
          />
          <Field
            name="unit"
            label="Unit (numeric only)"
            optional
            value={row?.unit}
          />
          <Field
            name="unitCode"
            label="UCUM unit code (optional)"
            optional
            value={row?.unitCode}
          />
          {encounter}
        </>
      )
    case "prescriptions":
      return (
        <>
          <Field
            name="medication"
            label="Medication and strength"
            value={row?.medication}
          />
          <Field
            name="instructions"
            type="textarea"
            label="Directions and duration"
            value={row?.instructions}
          />
        </>
      )
    case "diagnostic-results":
      return (
        <>
          <Field name="title" label="Report title" value={row?.title} />
          <Field
            name="reportStatus"
            label="Report status"
            options={["preliminary", "final"]}
            value={row?.reportStatus}
          />
          <Field
            name="observationIds"
            label="Observation IDs, separated by commas"
            value={row?.observationIds?.join(", ")}
          />
          <Field
            name="conclusion"
            type="textarea"
            label="Conclusion (optional)"
            optional
            value={row?.conclusion}
          />
        </>
      )
  }
}

export function Records({ kind, title }: { kind: Kind; title?: string }) {
  const { workspaceId, patientId, base } = useScope()
  const { encounterId, prescriptionId, resultId } = useParams<{
    encounterId?: string
    prescriptionId?: string
    resultId?: string
  }>()
  const id = encounterId || prescriptionId || resultId
  const route =
    kind === "encounters"
      ? "clinical/encounters"
      : kind === "prescriptions"
        ? "prescriptions"
        : kind === "diagnostic-results"
          ? "diagnostics/results"
          : null
  const scope = { workspaceId }
  function editor(refresh: () => void, row?: Entry) {
    return (
      <Expand label={row ? "Correct record" : "Add record"}>
        <Save
          path={row ? kind + "/" + row.id + "/amendments" : kind}
          query={row ? scope : undefined}
          label={row ? "Save correction" : "Save record"}
          refresh={refresh}
          body={row ? { version: row.record.version } : scope}
          transform={(fields) => {
            // The form leaves out empty fields, so name the values that were removed.
            const cleared = Object.fromEntries(
              (["reaction", "encounterId", "conclusion"] as const)
                .filter((name) => row?.[name] && !fields[name])
                .map((name) => [name, null])
            )
            // Leave the measurement intact when correcting only its description.
            if (
              row &&
              kind === "observations" &&
              fields.valueKind === row.valueKind &&
              fields.value === String(row.value) &&
              fields.unit === (row.unit ?? undefined) &&
              fields.unitCode === (row.unitCode ?? undefined)
            ) {
              const { display, encounterId, reasonCode } = fields
              return { display, encounterId, reasonCode, ...cleared }
            }
            return {
              ...fields,
              ...cleared,
              ...(!row && {
                eventAt: new Date(fields.eventAt + "+06:00").toISOString(),
              }),
              ...(kind === "diagnostic-results" && {
                observationIds: (fields.observationIds ?? "")
                  .split(",")
                  .map((v) => v.trim()),
              }),
              ...(fields.valueKind === "boolean" &&
                ["true", "false"].includes(fields.value ?? "") && {
                  value: fields.value === "true",
                }),
            }
          }}
        >
          {row ? (
            <Field
              name="reasonCode"
              label="Reason for correction"
              options={[
                "incorrect_entry",
                "additional_information",
                "status_change",
              ]}
            />
          ) : (
            <>
              <PatientPicker />
              <Field
                name="eventAt"
                type="datetime-local"
                label="Event time in Dhaka"
              />
            </>
          )}
          <Fields kind={kind} row={row} />
        </Save>
      </Expand>
    )
  }
  return (
    <Panel title={title ?? names[kind]}>
      <List<Entry>
        path={id ? kind + "/" + encodeURIComponent(id) : kind}
        detail={!!id}
        query={{ workspaceId, patientId }}
        tools={id ? undefined : (refresh) => editor(refresh)}
      >
        {(row, refresh) => {
          const r = row.record
          const path = kind + "/" + row.id
          return (
            <>
              <h2 className="font-semibold text-foreground">
                {row.medication ||
                  row.title ||
                  row.substance ||
                  row.display ||
                  row.encounterType ||
                  names[kind]}{" "}
                ·{" "}
                {row.cancelled
                  ? "Cancelled"
                  : r.status === "entered_in_error"
                    ? "Entered in error"
                    : row.status ||
                      row.reportStatus ||
                      row.clinicalStatus ||
                      r.status}
              </h2>
              <PatientLink id={r.patientId} />
              <p>
                {moment(r.eventAt)} · {r.author?.name} · Version {r.version}
              </p>
              <p className="whitespace-pre-wrap">
                {row.body || row.instructions || row.conclusion || row.reaction}
                {row.value != null &&
                  String(row.value) + " " + (row.unit ?? "")}
              </p>
              {row.endedAt && <p>Ended {moment(row.endedAt)}</p>}
              {row.results?.map(
                ({ content }) =>
                  content && (
                    <p key={content.id}>
                      {content.display} · {String(content.value)} {content.unit}
                    </p>
                  )
              )}
              {row.observationIds?.map((o) => (
                <p key={o}>Observation {o}</p>
              ))}
              <p className="text-xs text-muted-foreground">ID {row.id}</p>
              {route && !id && (
                <Link className={link} href={base + "/" + route + "/" + row.id}>
                  View details
                </Link>
              )}
              {!row.cancelled && r.status !== "entered_in_error" && (
                <>
                  {editor(refresh, row)}
                  {r.id && (
                    <Save
                      path={"patient-records/" + r.id + "/sign"}
                      label="Sign record"
                      body={{ version: r.version }}
                      confirm={
                        "Sign version " +
                        r.version +
                        " of this record? The signature is bound to this version and cannot be removed."
                      }
                      refresh={refresh}
                    />
                  )}
                  {kind === "encounters" && id && (
                    <>
                      <Expand label="Add visit note">
                        <Save
                          path="clinical-notes"
                          label="Save visit note"
                          query={scope}
                          body={{
                            ...scope,
                            patientId: r.patientId,
                            encounterId: row.id,
                            eventAt: r.eventAt,
                          }}
                          refresh={refresh}
                        >
                          <Field
                            name="body"
                            label="Visit note"
                            type="textarea"
                          />
                        </Save>
                      </Expand>
                      <Expand label="Add encounter diagnosis">
                        <p className="text-sm text-muted-foreground">
                          Requires the patient&apos;s separate diagnosis write
                          consent. Laravel will check access when you save.
                        </p>
                        <Save
                          path="diagnoses"
                          label="Save diagnosis"
                          query={scope}
                          body={{
                            ...scope,
                            patientId: r.patientId,
                            encounterId: row.id,
                            eventAt: r.eventAt,
                          }}
                          refresh={refresh}
                        >
                          <Field name="display" label="Diagnosis" />
                          <Field
                            name="clinicalStatus"
                            label="Clinical status"
                            options={["active", "inactive", "resolved"]}
                          />
                          <Field
                            name="codingSystem"
                            label="Code system (optional)"
                            options={["icd-10", "icd-11", "snomed-ct"]}
                            optional
                          />
                          <Field name="code" label="Code (optional)" optional />
                        </Save>
                      </Expand>
                      <Expand label="Add patient allergy">
                        <p className="text-sm text-muted-foreground">
                          Requires the patient&apos;s separate allergy write
                          consent. Laravel will check access when you save.
                        </p>
                        <Save
                          path="allergies"
                          label="Save allergy"
                          query={scope}
                          body={{
                            ...scope,
                            patientId: r.patientId,
                            eventAt: r.eventAt,
                          }}
                          refresh={refresh}
                        >
                          <Field name="substance" label="Substance" />
                          <Field
                            name="clinicalStatus"
                            label="Clinical status"
                            options={["active", "inactive", "resolved"]}
                          />
                          <Field
                            name="reaction"
                            label="Reaction (optional)"
                            optional
                          />
                          <Field
                            name="criticality"
                            label="Criticality (optional)"
                            options={["low", "high", "unable_to_assess"]}
                            optional
                          />
                        </Save>
                      </Expand>
                      {row.status === "completed" && (
                        <Expand label="Issue demo prescription">
                          <p className="text-sm text-muted-foreground">
                            Issuing creates an active record immediately. This
                            synthetic demo prescription is not electronically
                            signed or sent to a pharmacy.
                          </p>
                          <Save
                            path="prescriptions"
                            label="Issue synthetic prescription"
                            query={scope}
                            body={{
                              ...scope,
                              patientId: r.patientId,
                              encounterId: row.id,
                            }}
                            transform={(fields) => ({
                              ...fields,
                              eventAt: new Date().toISOString(),
                            })}
                            refresh={refresh}
                          >
                            <Field
                              name="medication"
                              label="Medication (synthetic demo only)"
                              value="Synthetic demo medication - not for clinical use"
                            />
                            <Field
                              name="instructions"
                              label="Instructions (synthetic demo only)"
                              type="textarea"
                              value="Synthetic demonstration only. Not for clinical use."
                            />
                          </Save>
                        </Expand>
                      )}
                    </>
                  )}
                  {kind === "encounters" && row.status === "in_progress" && (
                    <Save
                      label="Complete encounter"
                      path={path + "/complete"}
                      query={scope}
                      body={{ version: r.version }}
                      refresh={refresh}
                      confirm="Complete this encounter now?"
                    />
                  )}
                  {kind === "prescriptions" && (
                    <Save
                      label="Cancel prescription"
                      path={path + "/cancel"}
                      query={scope}
                      body={{
                        version: r.version,
                        reasonCode: "status_change",
                        cancelled: true,
                      }}
                      refresh={refresh}
                      confirm="Cancel this prescription?"
                    />
                  )}
                </>
              )}
            </>
          )
        }}
      </List>
    </Panel>
  )
}

type Order = {
  id: string
  version: number
  patientId: string
  testName: string
  resultId?: string
  status: string
}
function ReportOrder({
  order,
  refresh,
}: {
  order: Order
  refresh: () => void
}) {
  const { workspaceId, base } = useScope()
  const [page, setPage] = useState(1)
  return (
    <Expand label="Record result">
      <Read<Page<Entry>>
        path="observations"
        query={{ workspaceId, patientId: order.patientId, page, perPage: 50 }}
      >
        {({ data, meta }) => (
          <>
            <Link
              className={link}
              href={base + "/patients/" + order.patientId + "/health-profile"}
            >
              Open patient observations
            </Link>
            <Save
              path="diagnostic-results"
              label="Attach report"
              refresh={refresh}
              body={{
                workspaceId,
                patientId: order.patientId,
                orderId: order.id,
                orderVersion: order.version,
              }}
              transform={({ observationId, ...fields }) => ({
                ...fields,
                eventAt: new Date().toISOString(),
                observationIds: [observationId],
              })}
            >
              <Field name="title" label="Title" value={order.testName} />
              <Field
                name="reportStatus"
                label="Report status"
                options={["preliminary", "final"]}
              />
              <label>
                Observation
                <NativeSelect
                  required
                  className="block w-full rounded-2xl bg-muted/60 p-2 shadow-sm shadow-foreground/5"
                  name="observationId"
                  defaultValue=""
                >
                  <option value="">Choose a recorded value</option>
                  {data
                    .filter((e) => e.record.status !== "entered_in_error")
                    .map((o) => (
                      <option key={o.id} value={o.id}>
                        {o.display} · {String(o.value)} {o.unit} ·{" "}
                        {moment(o.record.eventAt)}
                      </option>
                    ))}
                </NativeSelect>
              </label>
              <Field
                name="conclusion"
                label="Conclusion (optional)"
                optional
                type="textarea"
              />
            </Save>
            {page > 1 && (
              <Button
                type="button"
                variant="link"
                className={link}
                onClick={() => setPage(page - 1)}
              >
                Newer observations
              </Button>
            )}
            {page * meta.perPage < meta.total && (
              <Button
                type="button"
                variant="link"
                className={link}
                onClick={() => setPage(page + 1)}
              >
                Older observations
              </Button>
            )}
          </>
        )}
      </Read>
    </Expand>
  )
}
export function Orders() {
  const { base, workspaceId, patientId } = useScope()
  const { orderId } = useParams<{ orderId?: string }>()
  return (
    <Panel title="Diagnostic orders">
      <List<Order>
        path={
          "diagnostic-orders" +
          (orderId ? "/" + encodeURIComponent(orderId) : "")
        }
        query={{ workspaceId, patientId }}
        detail={!!orderId}
        tools={
          orderId
            ? undefined
            : (refresh) => (
                <Expand label="New order">
                  <Save
                    path="diagnostic-orders"
                    label="Place order"
                    body={{ workspaceId }}
                    refresh={refresh}
                  >
                    <PatientPicker />
                    <Field name="testName" label="Test name" />
                  </Save>
                </Expand>
              )
        }
      >
        {(o, refresh) => (
          <>
            <h2 className="font-bold">
              {o.testName} · {o.status}
            </h2>
            <PatientLink id={o.patientId} />
            <p>
              <Link
                className={link}
                href={base + "/diagnostics/orders/" + o.id}
              >
                Order {o.id}
              </Link>
            </p>
            {o.resultId && (
              <Link
                className={link}
                href={base + "/diagnostics/results/" + o.resultId}
              >
                Open report
              </Link>
            )}
            {o.status === "ordered" && (
              <ReportOrder order={o} refresh={refresh} />
            )}
            {o.status === "ordered" && (
              <Save
                path={"diagnostic-orders/" + o.id + "/cancel"}
                body={{ workspaceId, version: o.version }}
                label="Cancel order"
                refresh={refresh}
                confirm="Cancel this order?"
              />
            )}
          </>
        )}
      </List>
    </Panel>
  )
}
