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
import { AmendmentHistory, CorrectionPanel } from "@/features/clinical-records"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

export interface PrescriptionLine {
  readonly id: string
  readonly position: number
  readonly medicationId: string | null
  readonly medicationName: string
  readonly doseQuantity: number | null
  readonly doseUnit: string | null
  readonly doseText: string
  readonly routeCode: string | null
  readonly frequencyText: string
  readonly asNeeded: boolean
  readonly durationDays: number | null
  readonly quantity: number | null
  readonly quantityUnit: string | null
  readonly refillsAllowed: number | null
  readonly substitutionAllowed: boolean
  readonly instructions: string | null
}

export interface PrescriptionRecord {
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

export interface Prescription {
  readonly id: string
  readonly encounterId: string | null
  readonly medication: string
  readonly instructions: string
  readonly cancelled: boolean
  readonly validUntil: string | null
  readonly items: readonly PrescriptionLine[]
  readonly record: PrescriptionRecord
}

interface PrescriptionPage {
  readonly data: readonly Prescription[]
  readonly meta?: { readonly total: number }
}

export interface DraftLine {
  readonly medicationName: string
  readonly doseText: string
  readonly frequencyText: string
  readonly durationDays: string
  readonly quantity: string
  readonly quantityUnit: string
  readonly refillsAllowed: string
  readonly instructions: string
}

/** A blank line; every required field empty. */
export function blankLine(): DraftLine {
  return {
    medicationName: "",
    doseText: "",
    frequencyText: "",
    durationDays: "",
    quantity: "",
    quantityUnit: "",
    refillsAllowed: "",
    instructions: "",
  }
}

/* -------------------------------------------------------------------- api */

type Query = Record<string, string | number | undefined>

export const prescriptionApi = {
  list(query: Query) {
    return providerRequests.get<PrescriptionPage>(`${ROOT}/prescriptions`, {
      query,
    })
  },
  get(id: string, workspaceId: string) {
    return providerRequests.get<Prescription>(
      `${ROOT}/prescriptions/${encodeURIComponent(id)}`,
      { query: { workspaceId } }
    )
  },
  create(body: Record<string, unknown>) {
    return providerRequests.request("POST", `${ROOT}/prescriptions`, { body })
  },
  cancel(id: string, workspaceId: string, version: number) {
    return providerRequests.request(
      "POST",
      `${ROOT}/prescriptions/${encodeURIComponent(id)}/cancel`,
      {
        body: {
          workspaceId,
          version,
          cancelled: true,
          reasonCode: "status_change",
        },
      }
    )
  },
}

/* ------------------------------------------------------------------ hooks */

const KEY = ["provider", "prescriptions"] as const

export function usePrescriptions(
  workspaceId: string,
  patientId: string,
  encounterId?: string
) {
  return useQuery({
    queryKey: [...KEY, workspaceId, patientId, encounterId ?? "all"],
    queryFn: () =>
      prescriptionApi.list({
        workspaceId,
        patientId,
        encounterId,
        perPage: 50,
      }),
    enabled: workspaceId.length > 0 && patientId.length > 0,
  })
}

export function usePrescription(id: string, workspaceId: string) {
  return useQuery({
    queryKey: [...KEY, "one", id, workspaceId],
    queryFn: () => prescriptionApi.get(id, workspaceId),
    enabled: id.length > 0 && workspaceId.length > 0,
  })
}

function useRefresh() {
  const client = useQueryClient()

  return () => client.invalidateQueries({ queryKey: KEY })
}

/* ---------------------------------------------------------------- helpers */

function when(value: string): string {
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

/** One draft line is valid when the three fields the server requires are filled. */
export function lineIsComplete(line: DraftLine): boolean {
  return (
    line.medicationName.trim().length > 0 &&
    line.doseText.trim().length > 0 &&
    line.frequencyText.trim().length > 0
  )
}

/** The body for one line: empty optional fields are left out, never sent as "". */
function lineBody(line: DraftLine): Record<string, unknown> {
  const duration = line.durationDays.trim()
  const quantity = line.quantity.trim()
  const refills = line.refillsAllowed.trim()
  const instructions = line.instructions.trim()

  return {
    medicationName: line.medicationName.trim(),
    doseText: line.doseText.trim(),
    frequencyText: line.frequencyText.trim(),
    ...(duration.length > 0
      ? { durationDays: Number.parseInt(duration, 10) }
      : {}),
    ...(quantity.length > 0
      ? {
          quantity: Number.parseFloat(quantity),
          quantityUnit: line.quantityUnit.trim() || "tablet",
        }
      : {}),
    ...(refills.length > 0
      ? { refillsAllowed: Number.parseInt(refills, 10) }
      : {}),
    ...(instructions.length > 0 ? { instructions } : {}),
  }
}

/* ------------------------------------------------------------------- form */

/**
 * Writes a prescription against a completed encounter.
 *
 * The server refuses a prescription for an encounter that is still open
 * (409 "Complete the encounter before issuing its prescription"), so this form
 * is only offered once the visit is closed.
 */
export function PrescribeForm({
  workspaceId,
  patientId,
  encounterId,
  allergyWarning,
}: {
  readonly workspaceId: string
  readonly patientId: string
  readonly encounterId: string
  readonly allergyWarning?: string | null
}) {
  const [lines, setLines] = useState<DraftLine[]>([blankLine()])
  const [validUntil, setValidUntil] = useState("")
  const [notice, setNotice] = useState<string | null>(null)
  const save = useMutation({
    mutationFn: (body: Record<string, unknown>) => prescriptionApi.create(body),
    onSuccess: () => {
      setLines([blankLine()])
      setValidUntil("")
      setNotice("Prescription signed. A pharmacy can now verify it.")
    },
  })
  const refresh = useRefresh()

  const complete = lines.filter(lineIsComplete)
  const until = validUntil.trim()

  function update(index: number, changes: Partial<DraftLine>): void {
    setLines((current) =>
      current.map((line, at) => (at === index ? { ...line, ...changes } : line))
    )
  }

  function submit(): void {
    setNotice(null)
    save.mutate(
      {
        patientId,
        workspaceId,
        eventAt: new Date().toISOString(),
        encounterId,
        items: complete.map(lineBody),
        ...(until.length > 0 ? { validUntil: until } : {}),
      },
      { onSuccess: () => refresh() }
    )
  }

  return (
    <SectionCard
      title="Write a prescription"
      description="One or more medicines. The newest prescription can be cancelled; a dispensed one cannot be changed."
    >
      {allergyWarning !== null && allergyWarning !== undefined ? (
        <p className="rounded-md border border-border bg-muted p-3 text-sm">
          Known allergies: {allergyWarning}
        </p>
      ) : null}

      <div className="space-y-4">
        {lines.map((line, index) => (
          <div
            key={index}
            className="space-y-3 rounded-md border border-border p-4"
          >
            <p className="text-sm font-semibold">Medicine {index + 1}</p>
            <div className="grid gap-3 sm:grid-cols-2">
              <FormField
                id={`med-name-${index}`}
                label="Medicine"
                className="sm:col-span-2"
              >
                <Input
                  id={`med-name-${index}`}
                  value={line.medicationName}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { medicationName: event.target.value })
                  }
                  placeholder="e.g. Amoxicillin 500 mg capsule"
                />
              </FormField>

              <FormField id={`med-dose-${index}`} label="Dose">
                <Input
                  id={`med-dose-${index}`}
                  value={line.doseText}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { doseText: event.target.value })
                  }
                  placeholder="e.g. 500 mg"
                />
              </FormField>

              <FormField id={`med-freq-${index}`} label="How often">
                <Input
                  id={`med-freq-${index}`}
                  value={line.frequencyText}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { frequencyText: event.target.value })
                  }
                  placeholder="e.g. three times a day after meals"
                />
              </FormField>

              <FormField id={`med-days-${index}`} label="For how many days">
                <Input
                  id={`med-days-${index}`}
                  type="number"
                  min={1}
                  max={3650}
                  value={line.durationDays}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { durationDays: event.target.value })
                  }
                />
              </FormField>

              <FormField
                id={`med-qty-${index}`}
                label="Total to dispense"
                hint="Lets a pharmacy dispense the line"
              >
                <Input
                  id={`med-qty-${index}`}
                  type="number"
                  min={1}
                  value={line.quantity}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { quantity: event.target.value })
                  }
                />
              </FormField>

              <FormField id={`med-unit-${index}`} label="Unit">
                <NativeSelect
                  id={`med-unit-${index}`}
                  value={line.quantityUnit}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { quantityUnit: event.target.value })
                  }
                >
                  <NativeSelectOption value="">Choose…</NativeSelectOption>
                  {["tablet", "capsule", "ml", "sachet", "vial", "tube"].map(
                    (unit) => (
                      <NativeSelectOption key={unit} value={unit}>
                        {unit}
                      </NativeSelectOption>
                    )
                  )}
                </NativeSelect>
              </FormField>

              <FormField id={`med-refills-${index}`} label="Refills allowed">
                <Input
                  id={`med-refills-${index}`}
                  type="number"
                  min={0}
                  max={12}
                  value={line.refillsAllowed}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { refillsAllowed: event.target.value })
                  }
                />
              </FormField>

              <FormField
                id={`med-note-${index}`}
                label="Instructions for the patient (optional)"
                className="sm:col-span-2"
              >
                <Textarea
                  id={`med-note-${index}`}
                  value={line.instructions}
                  disabled={save.isPending}
                  onChange={(event) =>
                    update(index, { instructions: event.target.value })
                  }
                  placeholder="e.g. Take with food. Finish the whole course."
                />
              </FormField>
            </div>

            {lines.length > 1 ? (
              <Button
                variant="outline"
                onClick={() =>
                  setLines((current) => current.filter((_, at) => at !== index))
                }
              >
                Remove this medicine
              </Button>
            ) : null}
          </div>
        ))}
      </div>

      <div className="flex flex-wrap items-end gap-3">
        <Button
          variant="outline"
          disabled={save.isPending || lines.length >= 20}
          onClick={() => setLines((current) => [...current, blankLine()])}
        >
          Add another medicine
        </Button>

        <FormField
          id="prescription-valid"
          label="The prescription is valid until (optional)"
        >
          <Input
            id="prescription-valid"
            type="date"
            value={validUntil}
            disabled={save.isPending}
            onChange={(event) => setValidUntil(event.target.value)}
          />
        </FormField>
      </div>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={save.isPending || complete.length === 0}
        onClick={submit}
      >
        {save.isPending ? "Signing…" : "Sign prescription"}
      </Button>
      {complete.length === 0 ? (
        <p className="text-xs text-muted-foreground">
          Fill the medicine, the dose and how often, for at least one line.
        </p>
      ) : null}
    </SectionCard>
  )
}

/* ------------------------------------------------------------------- list */

function LineSummary({ line }: { readonly line: PrescriptionLine }) {
  return (
    <li className="text-sm">
      <span className="font-medium">{line.medicationName}</span> —{" "}
      {line.doseText}, {line.frequencyText}
      {line.durationDays === null ? "" : ` for ${line.durationDays} days`}
      {line.quantity === null
        ? ""
        : ` · ${line.quantity} ${line.quantityUnit ?? ""} to dispense`}
      {line.refillsAllowed === null || line.refillsAllowed === 0
        ? ""
        : ` · ${line.refillsAllowed} refills`}
      {line.instructions === null ? (
        ""
      ) : (
        <span className="block text-xs text-muted-foreground">
          {line.instructions}
        </span>
      )}
    </li>
  )
}

/** Every prescription of one patient in this workspace, newest first. */
export function PrescriptionBoard({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId: string
}) {
  const prescriptions = usePrescriptions(workspaceId, patientId)

  if (prescriptions.isPending) {
    return (
      <SectionCard title="Prescriptions">
        <p className="text-sm text-muted-foreground">Loading…</p>
      </SectionCard>
    )
  }

  if (prescriptions.isError) {
    return (
      <SectionCard title="Prescriptions">
        <p role="alert" className="text-sm text-destructive">
          {reasonFor(prescriptions.error)}
        </p>
        <Button variant="outline" onClick={() => void prescriptions.refetch()}>
          Try again
        </Button>
      </SectionCard>
    )
  }

  const data = prescriptions.data.data

  return (
    <SectionCard title="Prescriptions">
      {data.length === 0 ? (
        <EmptyState
          icon="clipboard-check"
          title="No prescriptions yet"
          description="A prescription signed for this patient will be listed here."
        />
      ) : (
        <ul className="space-y-3">
          {data.map((prescription) => (
            <li
              key={prescription.id}
              className="space-y-2 rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <Link
                  href={`/w/${encodeURIComponent(workspaceId)}/prescriptions/${encodeURIComponent(prescription.id)}`}
                  className="text-sm font-semibold text-primary hover:underline"
                >
                  {prescription.cancelled ? "Cancelled · " : ""}
                  {when(prescription.record.eventAt)}
                </Link>
                <p className="text-xs text-muted-foreground">
                  {prescription.items.length} medicine
                  {prescription.items.length === 1 ? "" : "s"}
                  {prescription.validUntil === null
                    ? ""
                    : ` · valid until ${prescription.validUntil}`}
                </p>
              </div>
              {prescription.items.length === 0 ? (
                <p className="text-sm">{prescription.medication}</p>
              ) : (
                <ul className="space-y-1">
                  {prescription.items.map((line) => (
                    <LineSummary key={line.id} line={line} />
                  ))}
                </ul>
              )}
            </li>
          ))}
        </ul>
      )}
    </SectionCard>
  )
}

/** One prescription, with the cancel action the server allows. */
export function PrescriptionDetail({
  workspaceId,
  prescriptionId,
}: {
  readonly workspaceId: string
  readonly prescriptionId: string
}) {
  const prescription = usePrescription(prescriptionId, workspaceId)
  const [confirming, setConfirming] = useState(false)
  const cancel = useMutation({
    mutationFn: (version: number) =>
      prescriptionApi.cancel(prescriptionId, workspaceId, version),
  })
  const refresh = useRefresh()

  if (prescription.isPending) {
    return (
      <SectionCard title="Prescription">
        <p className="text-sm text-muted-foreground">Loading…</p>
      </SectionCard>
    )
  }

  if (prescription.isError) {
    return (
      <SectionCard title="Prescription">
        <p role="alert" className="text-sm text-destructive">
          This prescription could not be opened. {reasonFor(prescription.error)}
        </p>
        <Button variant="outline" onClick={() => void prescription.refetch()}>
          Try again
        </Button>
      </SectionCard>
    )
  }

  const data = prescription.data

  return (
    <div className="space-y-6">
      <SectionCard title="Prescription">
        <DetailList
          items={[
            { label: "Written", value: when(data.record.eventAt) },
            { label: "By", value: data.record.author?.name ?? "Recorded here" },
            { label: "Status", value: data.cancelled ? "Cancelled" : "Active" },
            {
              label: "Valid until",
              value: data.validUntil === null ? "No end date" : data.validUntil,
            },
            { label: "Record version", value: String(data.record.version) },
          ]}
        />

        {data.cancelled ? (
          <p className="text-sm text-muted-foreground">
            This prescription is cancelled. A pharmacy cannot dispense against
            it; write a new one instead.
          </p>
        ) : (
          <div className="space-y-2">
            <Notice
              error={cancel.error}
              notice={cancel.isSuccess ? "Prescription cancelled." : null}
            />
            {confirming ? (
              <div className="flex flex-wrap gap-2">
                <Button
                  disabled={cancel.isPending}
                  onClick={() =>
                    cancel.mutate(data.record.version, {
                      onSuccess: () => {
                        setConfirming(false)
                        refresh()
                        void prescription.refetch()
                      },
                      onError: () => setConfirming(false),
                    })
                  }
                >
                  {cancel.isPending ? "Cancelling…" : "Confirm cancel"}
                </Button>
                <Button variant="outline" onClick={() => setConfirming(false)}>
                  Keep it
                </Button>
              </div>
            ) : (
              <Button variant="outline" onClick={() => setConfirming(true)}>
                Cancel prescription
              </Button>
            )}
          </div>
        )}
      </SectionCard>

      <SectionCard title="Medicines">
        {data.items.length === 0 ? (
          <p className="text-sm">{data.instructions || data.medication}</p>
        ) : (
          <ul className="space-y-2">
            {data.items.map((line) => (
              <LineSummary key={line.id} line={line} />
            ))}
          </ul>
        )}
      </SectionCard>

      <SectionCard
        title="Correct this prescription"
        description="A prescription is corrected, never edited. The version you read is sent with your reason."
      >
        <AmendmentHistory
          amendments={(data.record as { amendments?: [] }).amendments}
        />
        <CorrectionPanel
          resource="prescriptions"
          entryId={data.id}
          version={data.record.version}
          queryKey={["provider", "prescriptions"]}
          label="Correct the prescription"
          fields={[
            {
              key: "medication",
              label: "Medicine",
              kind: "text",
              value: data.medication,
            },
            {
              key: "instructions",
              label: "Instructions",
              kind: "textarea",
              value: data.instructions,
            },
          ]}
        />
      </SectionCard>

      <SectionCard title="Pharmacy check">
        <p className="text-sm text-muted-foreground">
          A pharmacy with the patient&rsquo;s read consent can verify this
          prescription at <code>/api/v1/prescriptions/{"{id}"}/verify</code> and
          dispense against it.
        </p>
      </SectionCard>
    </div>
  )
}
