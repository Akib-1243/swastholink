"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import Link from "next/link"
import { useState } from "react"
import { DetailList } from "@/components/shared/detail-list"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { providerRequests } from "@/lib/api/provider-requests"
import { AmendmentHistory, CorrectionPanel } from "./correction-panel"
import { PrescribeForm, PrescriptionBoard } from "@/features/prescriptions"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

/** The record that holds one clinical entry. `version` is what a change sends back. */
export interface ChartRecord {
  readonly id: string
  readonly patientId: string
  readonly recordKind: string
  readonly status: string
  readonly eventAt: string
  readonly recordedAt: string
  readonly workspace: { readonly id: string; readonly name: string | null }
  readonly author: { readonly name: string } | null
  readonly version: number
  readonly hasContent: boolean
}

export const encounterTypes = [
  "outpatient",
  "inpatient",
  "emergency",
  "teleconsultation",
  "home_visit",
] as const

export type EncounterType = (typeof encounterTypes)[number]

const encounterTypeLabels: Readonly<Record<EncounterType, string>> = {
  outpatient: "Outpatient",
  inpatient: "Inpatient",
  emergency: "Emergency",
  teleconsultation: "Teleconsultation",
  home_visit: "Home visit",
}

export type EncounterStatus = "in_progress" | "completed"

/** One encounter as `GET /api/v1/encounters/{id}` returns it. */
export interface EncounterChartData {
  readonly id: string
  readonly appointmentId: string | null
  readonly encounterType: EncounterType
  readonly facilityId: string | null
  readonly status: EncounterStatus
  readonly endedAt: string | null
  readonly record: ChartRecord
}

export interface ClinicalNoteEntry {
  readonly id: string
  readonly encounterId: string | null
  readonly body: string
  readonly record: ChartRecord
}

export const diagnosisCodingSystems = ["icd-10", "icd-11", "snomed-ct"] as const

export type DiagnosisCodingSystem = (typeof diagnosisCodingSystems)[number]

export const clinicalStatuses = ["active", "inactive", "resolved"] as const

export type ClinicalStatus = (typeof clinicalStatuses)[number]

export interface DiagnosisEntry {
  readonly id: string
  readonly encounterId: string | null
  readonly codingSystem: DiagnosisCodingSystem | null
  readonly code: string | null
  readonly display: string
  readonly clinicalStatus: ClinicalStatus
  readonly record: ChartRecord
}

export const allergyCriticalities = ["low", "high", "unable_to_assess"] as const

export type AllergyCriticality = (typeof allergyCriticalities)[number]

const allergyCriticalityLabels: Readonly<Record<AllergyCriticality, string>> = {
  low: "Low",
  high: "High",
  unable_to_assess: "Unable to assess",
}

export interface AllergyEntry {
  readonly id: string
  readonly substance: string
  readonly reaction: string | null
  readonly criticality: AllergyCriticality | null
  readonly clinicalStatus: ClinicalStatus
  readonly record: ChartRecord
}

/** One page of entries. */
export interface EntryPage<T> {
  readonly data: readonly T[]
}

/** The filters a list accepts. */
export type ChartQuery = Record<string, string | number | undefined>

/** Where a new entry goes: a new record names the patient and the workspace. */
export interface NewEntryTarget {
  readonly patientId: string
  readonly workspaceId: string
  readonly eventAt: string
}

/* -------------------------------------------------------------------- api */

function url(resource: string, id?: string): string {
  return id === undefined
    ? `${ROOT}/${resource}`
    : `${ROOT}/${resource}/${encodeURIComponent(id)}`
}

/** HTTP calls for one encounter chart. Every route here is already served. */
export const encounterChartApi = {
  encounter(workspaceId: string, id: string) {
    return providerRequests.get<EncounterChartData>(url("encounters", id), {
      query: { workspaceId },
    })
  },
  complete(workspaceId: string, id: string, version: number) {
    // `workspaceId` is read by the controller's lookup, not by the request rules.
    return providerRequests.request(
      "POST",
      `${url("encounters", id)}/complete`,
      {
        body: { version, workspaceId },
      }
    )
  },
  notes(query: ChartQuery) {
    return providerRequests.get<EntryPage<ClinicalNoteEntry>>(
      url("clinical-notes"),
      { query }
    )
  },
  addNote(body: NewEntryTarget & { encounterId: string; body: string }) {
    return providerRequests.request("POST", url("clinical-notes"), { body })
  },
  diagnoses(query: ChartQuery) {
    return providerRequests.get<EntryPage<DiagnosisEntry>>(url("diagnoses"), {
      query,
    })
  },
  addDiagnosis(body: Record<string, unknown>) {
    return providerRequests.request("POST", url("diagnoses"), { body })
  },
  allergies(query: ChartQuery) {
    return providerRequests.get<EntryPage<AllergyEntry>>(url("allergies"), {
      query,
    })
  },
  addAllergy(body: Record<string, unknown>) {
    return providerRequests.request("POST", url("allergies"), { body })
  },
}

/* ------------------------------------------------------------------ hooks */

const KEY = ["provider", "encounter-chart"] as const

/** The encounter itself. */
export function useEncounterChart(workspaceId: string, encounterId: string) {
  return useQuery({
    queryKey: [...KEY, "encounter", workspaceId, encounterId],
    queryFn: () => encounterChartApi.encounter(workspaceId, encounterId),
    enabled: encounterId.length > 0,
  })
}

/** The notes written in this encounter. */
export function useEncounterNotes(
  workspaceId: string,
  patientId: string,
  encounterId: string
) {
  return useQuery({
    queryKey: [...KEY, "notes", workspaceId, patientId, encounterId],
    queryFn: () =>
      encounterChartApi.notes({ workspaceId, patientId, encounterId }),
    enabled: patientId.length > 0 && encounterId.length > 0,
  })
}

/** The diagnoses recorded against this encounter. */
export function useEncounterDiagnoses(
  workspaceId: string,
  patientId: string,
  encounterId: string
) {
  return useQuery({
    queryKey: [...KEY, "diagnoses", workspaceId, patientId, encounterId],
    queryFn: () =>
      encounterChartApi.diagnoses({ workspaceId, patientId, encounterId }),
    enabled: patientId.length > 0 && encounterId.length > 0,
  })
}

/**
 * Every allergy of the patient. An allergy belongs to the patient, not to one
 * visit: the API refuses an encounter filter for it.
 */
export function usePatientAllergies(workspaceId: string, patientId: string) {
  return useQuery({
    queryKey: [...KEY, "allergies", workspaceId, patientId],
    queryFn: () => encounterChartApi.allergies({ workspaceId, patientId }),
    enabled: patientId.length > 0,
  })
}

function useRefresh() {
  const client = useQueryClient()

  return () => client.invalidateQueries({ queryKey: KEY })
}

/** Writes a note, then refreshes the chart. */
export function useAddNote() {
  const refresh = useRefresh()

  return useMutation({
    mutationFn: encounterChartApi.addNote,
    onSuccess: refresh,
  })
}

/** Records a diagnosis, then refreshes the chart. */
export function useAddDiagnosis() {
  const refresh = useRefresh()

  return useMutation({
    mutationFn: encounterChartApi.addDiagnosis,
    onSuccess: refresh,
  })
}

/** Records an allergy, then refreshes the chart. */
export function useAddAllergy() {
  const refresh = useRefresh()

  return useMutation({
    mutationFn: encounterChartApi.addAllergy,
    onSuccess: refresh,
  })
}

/** Ends the encounter. */
export function useCompleteEncounter(workspaceId: string) {
  const refresh = useRefresh()

  return useMutation({
    mutationFn: (input: { id: string; version: number }) =>
      encounterChartApi.complete(workspaceId, input.id, input.version),
    onSuccess: refresh,
  })
}

/* ---------------------------------------------------------------- helpers */

function when(value: string): string {
  const date = new Date(value)

  if (Number.isNaN(date.getTime())) {
    return value
  }

  return date.toLocaleString("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
  })
}

/** What a failed request should tell the clinician. */
function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "The change was not saved."
}

function Notice({
  error,
  notice,
}: {
  readonly error: unknown
  readonly notice: string | null
}) {
  if (error !== null && error !== undefined) {
    return (
      <p role="alert" className="text-sm text-destructive">
        {reasonFor(error)}
      </p>
    )
  }

  if (notice !== null) {
    return (
      <p role="status" className="text-sm text-primary">
        {notice}
      </p>
    )
  }

  return null
}

function Loading() {
  return (
    <div role="status" aria-label="Loading" className="space-y-3">
      <div className="h-24 w-full rounded-md border border-border bg-card" />
      <div className="h-24 w-full rounded-md border border-border bg-card" />
    </div>
  )
}

function authorOf(entry: { record: { author: { name: string } | null } }) {
  return entry.record.author?.name ?? "Recorded here"
}

/* ------------------------------------------------------------------ forms */

interface Target {
  readonly workspaceId: string
  readonly patientId: string
  readonly encounterId: string
  readonly disabled: boolean
}

/** A consultation note, written against this encounter. */
export function NoteForm({
  workspaceId,
  patientId,
  encounterId,
  disabled,
}: Target) {
  const [body, setBody] = useState("")
  const [notice, setNotice] = useState<string | null>(null)
  const save = useAddNote()
  const trimmed = body.trim()

  function submit(): void {
    setNotice(null)
    save.mutate(
      {
        patientId,
        workspaceId,
        eventAt: new Date().toISOString(),
        encounterId,
        body: trimmed,
      },
      {
        onSuccess: () => {
          setBody("")
          setNotice("Note saved.")
        },
      }
    )
  }

  return (
    <SectionCard title="Add a note">
      <FormField
        id="note-body"
        label="Note"
        hint={`${body.length} of 20000 characters`}
      >
        <Textarea
          id="note-body"
          className="min-h-48"
          value={body}
          onChange={(event) => setBody(event.target.value)}
          placeholder={"Subjective:\n\nObjective:\n\nAssessment:\n\nPlan:"}
          disabled={disabled || save.isPending}
        />
      </FormField>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={disabled || save.isPending || trimmed.length === 0}
        onClick={submit}
      >
        {save.isPending ? "Saving…" : "Save note"}
      </Button>
    </SectionCard>
  )
}

/** A diagnosis recorded against this encounter. */
export function DiagnosisForm({
  workspaceId,
  patientId,
  encounterId,
  disabled,
}: Target) {
  const [form, setForm] = useState({
    display: "",
    code: "",
    codingSystem: "icd-10" as DiagnosisCodingSystem,
    clinicalStatus: "active" as ClinicalStatus,
  })
  const [notice, setNotice] = useState<string | null>(null)
  const save = useAddDiagnosis()

  function submit(): void {
    setNotice(null)
    const coded = form.code.trim().length > 0

    save.mutate(
      {
        patientId,
        workspaceId,
        eventAt: new Date().toISOString(),
        encounterId,
        display: form.display.trim(),
        clinicalStatus: form.clinicalStatus,
        ...(coded
          ? { code: form.code.trim(), codingSystem: form.codingSystem }
          : {}),
      },
      {
        onSuccess: () => {
          setForm((current) => ({ ...current, display: "", code: "" }))
          setNotice("Diagnosis recorded.")
        },
      }
    )
  }

  return (
    <SectionCard title="Record a diagnosis">
      <div className="grid gap-4 sm:grid-cols-2">
        <FormField
          id="diagnosis-display"
          label="Diagnosis"
          className="sm:col-span-2"
        >
          <Input
            id="diagnosis-display"
            value={form.display}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                display: event.target.value,
              }))
            }
            disabled={disabled || save.isPending}
          />
        </FormField>

        <FormField id="diagnosis-system" label="Coding system">
          <NativeSelect
            id="diagnosis-system"
            value={form.codingSystem}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                codingSystem: event.target.value as DiagnosisCodingSystem,
              }))
            }
            disabled={disabled || save.isPending}
          >
            {diagnosisCodingSystems.map((system) => (
              <NativeSelectOption key={system} value={system}>
                {system.toUpperCase()}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField
          id="diagnosis-code"
          label="Code"
          hint="Leave empty for free text"
        >
          <Input
            id="diagnosis-code"
            value={form.code}
            onChange={(event) =>
              setForm((current) => ({ ...current, code: event.target.value }))
            }
            disabled={disabled || save.isPending}
          />
        </FormField>

        <FormField id="diagnosis-status" label="Clinical status">
          <NativeSelect
            id="diagnosis-status"
            value={form.clinicalStatus}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                clinicalStatus: event.target.value as ClinicalStatus,
              }))
            }
            disabled={disabled || save.isPending}
          >
            {clinicalStatuses.map((status) => (
              <NativeSelectOption key={status} value={status}>
                {status}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>
      </div>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={
          disabled || save.isPending || form.display.trim().length === 0
        }
        onClick={submit}
      >
        {save.isPending ? "Saving…" : "Record diagnosis"}
      </Button>
    </SectionCard>
  )
}

/**
 * An allergy of the patient. An allergy is not tied to one visit, so this form
 * sends no `encounterId`: the API refuses that filter for allergies.
 */
export function AllergyForm({
  workspaceId,
  patientId,
  disabled,
}: {
  readonly workspaceId: string
  readonly patientId: string
  readonly disabled: boolean
}) {
  const [form, setForm] = useState({
    substance: "",
    reaction: "",
    criticality: "unable_to_assess" as AllergyCriticality,
    clinicalStatus: "active" as ClinicalStatus,
  })
  const [notice, setNotice] = useState<string | null>(null)
  const save = useAddAllergy()

  function submit(): void {
    setNotice(null)

    save.mutate(
      {
        patientId,
        workspaceId,
        eventAt: new Date().toISOString(),
        substance: form.substance.trim(),
        clinicalStatus: form.clinicalStatus,
        criticality: form.criticality,
        ...(form.reaction.trim().length > 0
          ? { reaction: form.reaction.trim() }
          : {}),
      },
      {
        onSuccess: () => {
          setForm((current) => ({ ...current, substance: "", reaction: "" }))
          setNotice("Allergy recorded.")
        },
      }
    )
  }

  return (
    <SectionCard title="Record an allergy">
      <div className="grid gap-4 sm:grid-cols-2">
        <FormField id="allergy-substance" label="Substance">
          <Input
            id="allergy-substance"
            value={form.substance}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                substance: event.target.value,
              }))
            }
            disabled={disabled || save.isPending}
          />
        </FormField>

        <FormField id="allergy-reaction" label="Reaction">
          <Input
            id="allergy-reaction"
            value={form.reaction}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                reaction: event.target.value,
              }))
            }
            disabled={disabled || save.isPending}
          />
        </FormField>

        <FormField id="allergy-criticality" label="Criticality">
          <NativeSelect
            id="allergy-criticality"
            value={form.criticality}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                criticality: event.target.value as AllergyCriticality,
              }))
            }
            disabled={disabled || save.isPending}
          >
            {allergyCriticalities.map((criticality) => (
              <NativeSelectOption key={criticality} value={criticality}>
                {allergyCriticalityLabels[criticality]}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField id="allergy-status" label="Clinical status">
          <NativeSelect
            id="allergy-status"
            value={form.clinicalStatus}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                clinicalStatus: event.target.value as ClinicalStatus,
              }))
            }
            disabled={disabled || save.isPending}
          >
            {clinicalStatuses.map((status) => (
              <NativeSelectOption key={status} value={status}>
                {status}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>
      </div>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={
          disabled || save.isPending || form.substance.trim().length === 0
        }
        onClick={submit}
      >
        {save.isPending ? "Saving…" : "Record allergy"}
      </Button>
    </SectionCard>
  )
}

/* ------------------------------------------------------------------ lists */

function NoteList({ notes }: { readonly notes: readonly ClinicalNoteEntry[] }) {
  if (notes.length === 0) {
    return (
      <EmptyState
        icon="file-text"
        title="No notes yet"
        description="A note written for this encounter will be listed here."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {notes.map((note) => (
        <li
          key={note.id}
          className="rounded-md border border-border bg-card p-4"
        >
          <p className="text-sm whitespace-pre-line">{note.body}</p>
          <p className="mt-2 text-xs text-muted-foreground">
            {authorOf(note)} · {when(note.record.eventAt)}
            {note.record.status === "entered_in_error"
              ? " · entered in error"
              : ""}
          </p>
          <AmendmentHistory
            amendments={(note.record as { amendments?: [] }).amendments}
          />
          <CorrectionPanel
            resource="clinical-notes"
            entryId={note.id}
            version={note.record.version}
            queryKey={["provider", "encounter-chart"]}
            fields={[
              {
                key: "body",
                label: "Note",
                kind: "textarea",
                value: note.body,
              },
            ]}
          />
        </li>
      ))}
    </ul>
  )
}

function DiagnosisList({
  diagnoses,
}: {
  readonly diagnoses: readonly DiagnosisEntry[]
}) {
  if (diagnoses.length === 0) {
    return (
      <EmptyState
        icon="clipboard-check"
        title="No diagnoses yet"
        description="A diagnosis recorded against this encounter will be listed here."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {diagnoses.map((diagnosis) => (
        <li
          key={diagnosis.id}
          className="rounded-md border border-border bg-card p-4"
        >
          <p className="text-sm font-semibold">{diagnosis.display}</p>
          <p className="mt-1 text-xs text-muted-foreground">
            {diagnosis.code !== null
              ? `${diagnosis.codingSystem ?? "uncoded"} ${diagnosis.code} · `
              : ""}
            {diagnosis.clinicalStatus} · {when(diagnosis.record.eventAt)}
          </p>
          <AmendmentHistory
            amendments={(diagnosis.record as { amendments?: [] }).amendments}
          />
          <CorrectionPanel
            resource="diagnoses"
            entryId={diagnosis.id}
            version={diagnosis.record.version}
            queryKey={["provider", "encounter-chart"]}
            fields={[
              {
                key: "display",
                label: "Diagnosis",
                kind: "text",
                value: diagnosis.display,
              },
              {
                key: "code",
                label: "Code (with its system)",
                kind: "text",
                value: diagnosis.code ?? "",
              },
              {
                key: "clinicalStatus",
                label: "Clinical status",
                kind: "select",
                value: diagnosis.clinicalStatus,
                options: ["active", "inactive", "resolved"],
              },
            ]}
          />
        </li>
      ))}
    </ul>
  )
}

function AllergyList({
  allergies,
}: {
  readonly allergies: readonly AllergyEntry[]
}) {
  if (allergies.length === 0) {
    return (
      <EmptyState
        icon="activity"
        title="No allergies recorded"
        description="An allergy recorded for this patient will be listed here."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {allergies.map((allergy) => (
        <li
          key={allergy.id}
          className="rounded-md border border-border bg-card p-4"
        >
          <p className="text-sm font-semibold">{allergy.substance}</p>
          <p className="mt-1 text-xs text-muted-foreground">
            {allergy.reaction ?? "No reaction recorded"} ·{" "}
            {allergy.criticality !== null
              ? allergyCriticalityLabels[allergy.criticality]
              : "Criticality not assessed"}{" "}
            · {allergy.clinicalStatus}
          </p>
        </li>
      ))}
    </ul>
  )
}

/* ------------------------------------------------------------------ chart */

/** One encounter: what it is, what was written in it, and how to close it. */
export function EncounterChart({
  workspaceId,
  encounterId,
}: {
  readonly workspaceId: string
  readonly encounterId: string
}) {
  const encounter = useEncounterChart(workspaceId, encounterId)
  const patientId = encounter.data?.record.patientId ?? ""
  const notes = useEncounterNotes(workspaceId, patientId, encounterId)
  const diagnoses = useEncounterDiagnoses(workspaceId, patientId, encounterId)
  const allergies = usePatientAllergies(workspaceId, patientId)
  const complete = useCompleteEncounter(workspaceId)
  const [confirming, setConfirming] = useState(false)

  if (encounter.isPending) {
    return <Loading />
  }

  if (encounter.isError) {
    return (
      <div
        role="alert"
        className="space-y-3 rounded-md border border-border p-5"
      >
        <p className="text-sm font-semibold">
          This encounter could not be opened.
        </p>
        <p className="text-sm text-muted-foreground">
          It may belong to another workspace, or you may not have access.{" "}
          {reasonFor(encounter.error)}
        </p>
        <Button variant="outline" onClick={() => void encounter.refetch()}>
          Try again
        </Button>
      </div>
    )
  }

  const data = encounter.data
  const closed = data.status === "completed"

  return (
    <div className="space-y-6">
      <SectionCard title="Visit">
        <Link
          href={`/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}`}
          className="text-sm font-semibold text-primary hover:underline"
        >
          Open the patient&rsquo;s chart
        </Link>

        <DetailList
          items={[
            {
              label: "Encounter type",
              value: encounterTypeLabels[data.encounterType],
            },
            { label: "Status", value: closed ? "Completed" : "In progress" },
            { label: "Started", value: when(data.record.eventAt) },
            {
              label: "Ended",
              value: data.endedAt === null ? "Not yet" : when(data.endedAt),
            },
            { label: "Opened by", value: authorOf(data) },
            { label: "Record version", value: String(data.record.version) },
          ]}
        />

        {closed ? (
          <p className="text-sm text-muted-foreground">
            This encounter is complete. A later change is an amendment, not an
            edit.
          </p>
        ) : (
          <div className="space-y-2">
            <Notice
              error={complete.error}
              notice={complete.isSuccess ? "Encounter completed." : null}
            />
            {confirming ? (
              <div className="flex flex-wrap gap-2">
                <Button
                  disabled={complete.isPending}
                  onClick={() =>
                    complete.mutate(
                      { id: data.id, version: data.record.version },
                      { onSettled: () => setConfirming(false) }
                    )
                  }
                >
                  {complete.isPending ? "Completing…" : "Confirm complete"}
                </Button>
                <Button variant="outline" onClick={() => setConfirming(false)}>
                  Keep it open
                </Button>
              </div>
            ) : (
              <Button onClick={() => setConfirming(true)}>
                Complete encounter
              </Button>
            )}
          </div>
        )}
      </SectionCard>

      <SectionCard title="Clinical notes">
        {notes.isPending ? (
          <Loading />
        ) : notes.isError ? (
          <p role="alert" className="text-sm text-destructive">
            {reasonFor(notes.error)}
          </p>
        ) : (
          <NoteList notes={notes.data.data} />
        )}
      </SectionCard>

      <SectionCard title="Diagnoses">
        {diagnoses.isPending ? (
          <Loading />
        ) : diagnoses.isError ? (
          <p role="alert" className="text-sm text-destructive">
            {reasonFor(diagnoses.error)}
          </p>
        ) : (
          <DiagnosisList diagnoses={diagnoses.data.data} />
        )}
      </SectionCard>

      <SectionCard title="Allergies">
        {allergies.isPending ? (
          <Loading />
        ) : allergies.isError ? (
          <p role="alert" className="text-sm text-destructive">
            {reasonFor(allergies.error)}
          </p>
        ) : (
          <AllergyList allergies={allergies.data.data} />
        )}
      </SectionCard>

      <PrescriptionBoard workspaceId={workspaceId} patientId={patientId} />

      {closed ? (
        <PrescribeForm
          workspaceId={workspaceId}
          patientId={patientId}
          encounterId={encounterId}
          allergyWarning={
            allergies.data !== undefined && allergies.data.data.length > 0
              ? allergies.data.data.map((entry) => entry.substance).join(", ")
              : null
          }
        />
      ) : (
        <SectionCard title="Prescriptions">
          <p className="text-sm text-muted-foreground">
            Complete the encounter first. The server refuses a prescription for
            a visit that is still open.
          </p>
        </SectionCard>
      )}

      {closed ? null : (
        <>
          <NoteForm
            workspaceId={workspaceId}
            patientId={patientId}
            encounterId={encounterId}
            disabled={closed}
          />
          <DiagnosisForm
            workspaceId={workspaceId}
            patientId={patientId}
            encounterId={encounterId}
            disabled={closed}
          />
          <AllergyForm
            workspaceId={workspaceId}
            patientId={patientId}
            disabled={closed}
          />
        </>
      )}
    </div>
  )
}
