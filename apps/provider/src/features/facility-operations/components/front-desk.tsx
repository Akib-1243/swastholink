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
import { useState } from "react"
import { DetailList } from "@/components/shared/detail-list"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { providerRequests } from "@/lib/api/provider-requests"

const ROOT = "/api/v1/healthcare-operations"

/* ------------------------------------------------------------------ types */

type Row = Record<string, unknown>

interface ListPage {
  readonly data: readonly Row[]
  readonly meta?: { readonly total: number; readonly page: number }
}

export const wardTypes = [
  "general",
  "cabin",
  "icu",
  "hdu",
  "nicu",
  "maternity",
  "emergency",
  "isolation",
] as const

export const bedTypes = [
  "general",
  "cabin",
  "icu",
  "hdu",
  "ccu",
  "nicu",
  "picu",
  "isolation",
] as const

export const dischargeTypes = [
  "home",
  "hospital",
  "transfer",
  "self",
  "cancelled",
] as const

export const admissionPriorities = ["planned", "urgent", "emergency"] as const

/* -------------------------------------------------------------------- api */

function url(path: string): string {
  return `${ROOT}/${path}`
}

type Query = Record<string, string | number | undefined>

function list(resource: string, query: Query) {
  return providerRequests.get<ListPage>(url(resource), { query })
}

export const frontDeskApi = {
  wards: (q: Query) => list("ward-management", q),
  createWard: (body: Record<string, unknown>) =>
    providerRequests.request("POST", url("ward-management"), { body }),
  updateWard: (id: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "PATCH",
      url(`ward-management/${encodeURIComponent(id)}`),
      { body }
    ),

  beds: (q: Query) => list("bed-management", q),
  createBed: (body: Record<string, unknown>) =>
    providerRequests.request("POST", url("bed-management"), { body }),
  updateBed: (id: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "PATCH",
      url(`bed-management/${encodeURIComponent(id)}`),
      { body }
    ),
  assignBed: (id: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "POST",
      url(`bed-management/${encodeURIComponent(id)}/assign`),
      { body }
    ),
  releaseBed: (id: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "POST",
      url(`bed-management/${encodeURIComponent(id)}/release`),
      { body }
    ),

  admissions: (q: Query) => list("admission-management", q),
  requestAdmission: (body: Record<string, unknown>) =>
    providerRequests.request("POST", url("admission-management"), { body }),
  admissionStep: (id: string, step: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "POST",
      url(`admission-management/${encodeURIComponent(id)}/${step}`),
      { body }
    ),

  stays: (q: Query) => list("inpatient-management", q),
  openStay: (body: Record<string, unknown>) =>
    providerRequests.request("POST", url("inpatient-management"), { body }),
  stayStep: (id: string, step: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "POST",
      url(`inpatient-management/${encodeURIComponent(id)}/${step}`),
      { body }
    ),

  transfers: (q: Query) => list("transfer-management", q),
  requestTransfer: (body: Record<string, unknown>) =>
    providerRequests.request("POST", url("transfer-management"), { body }),
  transferStep: (id: string, step: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "POST",
      url(`transfer-management/${encodeURIComponent(id)}/${step}`),
      { body }
    ),

  summaries: (q: Query) => list("discharge-management", q),
  writeSummary: (body: Record<string, unknown>) =>
    providerRequests.request("POST", url("discharge-management"), { body }),
  approveSummary: (id: string, body: Record<string, unknown>) =>
    providerRequests.request(
      "POST",
      url(`discharge-management/${encodeURIComponent(id)}/approve`),
      { body }
    ),

  facilities: () =>
    providerRequests.get<ListPage>(`/api/v1/facilities`, {
      query: { perPage: 50 },
    }),
  patients: (q: Query) =>
    providerRequests.get<ListPage>(`/api/v1/patients`, {
      query: { ...q, perPage: 50 },
    }),
}

/* ------------------------------------------------------------------ hooks */

const KEY = ["provider", "front-desk"] as const

function useList(resource: string, workspaceId: string, query: Query = {}) {
  return useQuery({
    queryKey: [...KEY, resource, workspaceId, query],
    queryFn: () => list(resource, { workspaceId, perPage: 50, ...query }),
    enabled: workspaceId.length > 0,
  })
}

export const useWards = (workspaceId: string) =>
  useList("ward-management", workspaceId)
export const useBeds = (workspaceId: string) =>
  useList("bed-management", workspaceId)
export const useAdmissions = (workspaceId: string) =>
  useList("admission-management", workspaceId)
export const useStays = (workspaceId: string) =>
  useList("inpatient-management", workspaceId)
export const useTransfers = (workspaceId: string) =>
  useList("transfer-management", workspaceId)
export const useSummaries = (workspaceId: string) =>
  useList("discharge-management", workspaceId)

function useRefresh() {
  const client = useQueryClient()

  return () => client.invalidateQueries({ queryKey: KEY })
}

/* ---------------------------------------------------------------- helpers */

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

export function when(value: unknown): string {
  if (typeof value !== "string" || value.length === 0) {
    return "Not yet"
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
  return <p className="text-sm text-muted-foreground">Loading…</p>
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

const statusWords: Readonly<Record<string, string>> = {
  available: "Available",
  occupied: "Occupied",
  reserved: "Reserved",
  cleaning: "Cleaning",
  maintenance: "Maintenance",
  closed: "Closed",
  active: "Active",
  requested: "Requested",
  approved: "Approved",
  declined: "Declined",
  admitted: "Admitted",
  cancelled: "Cancelled",
  accepted: "Accepted",
  completed: "Completed",
  draft: "Draft",
  discharged: "Discharged",
}

export function statusWord(status: string): string {
  return statusWords[status] ?? status.replaceAll("_", " ")
}

function Badge({ value }: { readonly value: string }) {
  return (
    <span className="rounded-full border border-border px-2 py-0.5 text-xs">
      {statusWord(value)}
    </span>
  )
}

/** A facility id, chosen from the list, with a manual fallback when it will not load. */
function FacilityPicker({
  value,
  onChange,
}: {
  readonly value: string
  readonly onChange: (next: string) => void
}) {
  const facilities = useQuery({
    queryKey: [...KEY, "facilities"],
    queryFn: () => frontDeskApi.facilities(),
    retry: false,
  })

  if (facilities.isPending) {
    return (
      <FormField id="facility" label="Facility">
        <Input
          id="facility"
          value={value}
          onChange={(event) => onChange(event.target.value)}
          placeholder="Facility id"
        />
      </FormField>
    )
  }

  if (facilities.isError || facilities.data.data.length === 0) {
    return (
      <FormField
        id="facility"
        label="Facility"
        hint="The facility list could not be loaded. Paste the facility id."
      >
        <Input
          id="facility"
          value={value}
          onChange={(event) => onChange(event.target.value)}
          placeholder="Facility id"
        />
      </FormField>
    )
  }

  return (
    <FormField id="facility" label="Facility">
      <NativeSelect
        id="facility"
        value={value}
        onChange={(event) => onChange(event.target.value)}
      >
        <NativeSelectOption value="">Choose…</NativeSelectOption>
        {facilities.data.data.map((row) => {
          const id = text(row, "id")
          const name = text(row, "name", "displayName")

          return (
            <NativeSelectOption key={id} value={id}>
              {name.length > 0 ? name : id}
            </NativeSelectOption>
          )
        })}
      </NativeSelect>
    </FormField>
  )
}

/* ------------------------------------------------------------------ wards */

/** Wards, and the beds that belong to them. */
export function WardBoard({ workspaceId }: { readonly workspaceId: string }) {
  const wards = useWards(workspaceId)
  const beds = useBeds(workspaceId)
  const refresh = useRefresh()
  const [creating, setCreating] = useState(false)
  const [form, setForm] = useState({
    facilityId: "",
    code: "",
    name: "",
    wardType: "general",
    genderRule: "any",
  })
  const [notice, setNotice] = useState<string | null>(null)
  const create = useMutation({
    mutationFn: () => frontendWardBody(form),
    onSuccess: () => {
      setForm({
        facilityId: "",
        code: "",
        name: "",
        wardType: "general",
        genderRule: "any",
      })
      setNotice("Ward created. Add its beds next.")
      refresh()
    },
  })

  function frontendWardBody(input: typeof form): Promise<unknown> {
    return frontDeskApi.createWard({
      workspaceId,
      facilityId: input.facilityId,
      code: input.code.trim(),
      name: input.name.trim(),
      wardType: input.wardType,
      genderRule: input.genderRule,
    })
  }

  const complete =
    form.facilityId !== "" && form.code.trim() !== "" && form.name.trim() !== ""
  const bedRows = beds.data?.data ?? []

  return (
    <div className="space-y-6">
      <SectionCard
        title="Wards"
        description="A bed must belong to a ward; a ward must belong to a facility of this organization."
      >
        {wards.isPending ? (
          <Loading />
        ) : wards.isError ? (
          <Failed error={wards.error} retry={() => void wards.refetch()} />
        ) : wards.data.data.length === 0 ? (
          <EmptyState
            icon="clipboard-check"
            title="No wards yet"
            description="Create the first ward before adding beds."
          />
        ) : (
          <ul className="space-y-3">
            {wards.data.data.map((ward) => {
              const id = text(ward, "id")
              const mine = bedRows.filter((bed) => text(bed, "wardId") === id)
              const free = mine.filter(
                (bed) => text(bed, "status") === "available"
              ).length

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {text(ward, "name")} · {text(ward, "code")}
                    </p>
                    <Badge value={text(ward, "status") || "active"} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {text(ward, "wardType").replaceAll("_", " ")} ·{" "}
                    {text(ward, "genderRule") || "any"} · {mine.length} bed
                    {mine.length === 1 ? "" : "s"}, {free} available
                  </p>
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard title="New ward">
        <div className="grid gap-3 sm:grid-cols-2">
          <FacilityPicker
            value={form.facilityId}
            onChange={(next) =>
              setForm((current) => ({ ...current, facilityId: next }))
            }
          />
          <FormField id="ward-code" label="Code">
            <Input
              id="ward-code"
              value={form.code}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({ ...current, code: event.target.value }))
              }
              placeholder="e.g. W-A"
            />
          </FormField>
          <FormField id="ward-name" label="Name">
            <Input
              id="ward-name"
              value={form.name}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({ ...current, name: event.target.value }))
              }
              placeholder="e.g. General ward A"
            />
          </FormField>
          <FormField id="ward-type" label="Ward type">
            <NativeSelect
              id="ward-type"
              value={form.wardType}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  wardType: event.target.value,
                }))
              }
            >
              {wardTypes.map((value) => (
                <NativeSelectOption key={value} value={value}>
                  {value}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="ward-gender" label="Gender rule">
            <NativeSelect
              id="ward-gender"
              value={form.genderRule}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  genderRule: event.target.value,
                }))
              }
            >
              {["any", "female", "male"].map((value) => (
                <NativeSelectOption key={value} value={value}>
                  {value}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
        </div>

        <Notice error={create.error} notice={notice} />

        <div className="flex flex-wrap gap-2">
          <Button
            disabled={create.isPending || !complete}
            onClick={() => create.mutate()}
          >
            {create.isPending ? "Creating…" : "Create ward"}
          </Button>
          {creating ? (
            <Button variant="outline" onClick={() => setCreating(false)}>
              Done
            </Button>
          ) : null}
        </div>
        {!complete ? (
          <p className="text-xs text-muted-foreground">
            A ward needs a facility, a code and a name.
          </p>
        ) : null}
      </SectionCard>
    </div>
  )
}

/* ------------------------------------------------------------------- beds */

export function BedBoard({ workspaceId }: { readonly workspaceId: string }) {
  const beds = useBeds(workspaceId)
  const wards = useWards(workspaceId)
  const stays = useStays(workspaceId)
  const refresh = useRefresh()
  const [form, setForm] = useState({
    wardId: "",
    code: "",
    bedType: "general",
    label: "",
  })
  const [notice, setNotice] = useState<string | null>(null)
  const [assigning, setAssigning] = useState<string | null>(null)
  const [stayId, setStayId] = useState("")

  const create = useMutation({
    mutationFn: () =>
      frontDeskApi.createBed({
        workspaceId,
        wardId: form.wardId,
        code: form.code.trim(),
        bedType: form.bedType,
        ...(form.label.trim().length > 0 ? { label: form.label.trim() } : {}),
      }),
    onSuccess: () => {
      setForm({ wardId: form.wardId, code: "", bedType: "general", label: "" })
      setNotice("Bed added to the ward.")
      refresh()
    },
  })

  const setStatus = useMutation({
    mutationFn: (input: { id: string; version: number; status: string }) =>
      frontDeskApi.updateBed(input.id, {
        workspaceId,
        version: input.version,
        status: input.status,
      }),
    onSuccess: () => {
      setNotice("Bed status updated.")
      refresh()
    },
  })

  const assign = useMutation({
    mutationFn: (input: { id: string; version: number }) =>
      frontDeskApi.assignBed(input.id, {
        workspaceId,
        version: input.version,
        stayId,
      }),
    onSuccess: () => {
      setAssigning(null)
      setStayId("")
      setNotice("Bed assigned to the stay.")
      refresh()
    },
  })

  const release = useMutation({
    mutationFn: (input: { id: string; version: number }) =>
      frontDeskApi.releaseBed(input.id, {
        workspaceId,
        version: input.version,
      }),
    onSuccess: () => {
      setNotice("Bed released and marked for cleaning.")
      refresh()
    },
  })

  const wardName = (id: string) => {
    const ward = wards.data?.data.find((row) => text(row, "id") === id)

    return ward === undefined ? "Ward" : text(ward, "name") || "Ward"
  }

  return (
    <div className="space-y-6">
      <SectionCard
        title="Beds"
        description="An available bed can be given to an open stay; releasing it frees the bed and marks it for cleaning."
      >
        <Notice
          error={setStatus.error ?? assign.error ?? release.error}
          notice={notice}
        />

        {beds.isPending ? (
          <Loading />
        ) : beds.isError ? (
          <Failed error={beds.error} retry={() => void beds.refetch()} />
        ) : beds.data.data.length === 0 ? (
          <EmptyState
            icon="clipboard-check"
            title="No beds yet"
            description="Add a bed to a ward below."
          />
        ) : (
          <ul className="space-y-3">
            {beds.data.data.map((bed) => {
              const id = text(bed, "id")
              const version = Number(text(bed, "version") || "1")
              const status = text(bed, "status")
              const busy =
                setStatus.isPending || assign.isPending || release.isPending

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {wardName(text(bed, "wardId"))} · {text(bed, "code")}
                      {text(bed, "label").length > 0
                        ? ` (${text(bed, "label")})`
                        : ""}
                    </p>
                    <Badge value={status} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {text(bed, "bedType").replaceAll("_", " ")}
                    {text(bed, "stayId").length > 0
                      ? " · a stay is using this bed"
                      : ""}
                  </p>

                  <div className="mt-2 flex flex-wrap gap-2">
                    {status === "available" ? (
                      assigning === id ? (
                        <>
                          <NativeSelect
                            value={stayId}
                            onChange={(event) => setStayId(event.target.value)}
                            aria-label="Stay"
                          >
                            <NativeSelectOption value="">
                              Choose a stay…
                            </NativeSelectOption>
                            {(stays.data?.data ?? []).map((stay) => (
                              <NativeSelectOption
                                key={text(stay, "id")}
                                value={text(stay, "id")}
                              >
                                {text(stay, "patientName", "patientId")} ·{" "}
                                {statusWord(text(stay, "status"))}
                              </NativeSelectOption>
                            ))}
                          </NativeSelect>
                          <Button
                            disabled={busy || stayId === ""}
                            onClick={() => assign.mutate({ id, version })}
                          >
                            {assign.isPending ? "Assigning…" : "Assign"}
                          </Button>
                          <Button
                            variant="outline"
                            onClick={() => setAssigning(null)}
                          >
                            Cancel
                          </Button>
                        </>
                      ) : (
                        <Button
                          variant="outline"
                          onClick={() => setAssigning(id)}
                        >
                          Assign to a stay
                        </Button>
                      )
                    ) : null}

                    {status === "occupied" ? (
                      <Button
                        variant="outline"
                        disabled={busy}
                        onClick={() => release.mutate({ id, version })}
                      >
                        Release bed
                      </Button>
                    ) : null}

                    {status !== "occupied" ? (
                      <Button
                        variant="outline"
                        disabled={busy}
                        onClick={() =>
                          setStatus.mutate({
                            id,
                            version,
                            status:
                              status === "closed" ? "available" : "closed",
                          })
                        }
                      >
                        {status === "closed" ? "Reopen" : "Close bed"}
                      </Button>
                    ) : null}
                  </div>
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard title="New bed">
        <div className="grid gap-3 sm:grid-cols-2">
          <FormField id="bed-ward" label="Ward">
            <NativeSelect
              id="bed-ward"
              value={form.wardId}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  wardId: event.target.value,
                }))
              }
            >
              <NativeSelectOption value="">Choose a ward…</NativeSelectOption>
              {(wards.data?.data ?? []).map((ward) => (
                <NativeSelectOption
                  key={text(ward, "id")}
                  value={text(ward, "id")}
                >
                  {text(ward, "name")} · {text(ward, "code")}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="bed-code" label="Bed code">
            <Input
              id="bed-code"
              value={form.code}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({ ...current, code: event.target.value }))
              }
              placeholder="e.g. A-01"
            />
          </FormField>
          <FormField id="bed-type" label="Bed type">
            <NativeSelect
              id="bed-type"
              value={form.bedType}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  bedType: event.target.value,
                }))
              }
            >
              {bedTypes.map((value) => (
                <NativeSelectOption key={value} value={value}>
                  {value}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="bed-label" label="Label (optional)">
            <Input
              id="bed-label"
              value={form.label}
              disabled={create.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  label: event.target.value,
                }))
              }
            />
          </FormField>
        </div>

        <Notice error={create.error} notice={null} />

        <Button
          disabled={
            create.isPending || form.wardId === "" || form.code.trim() === ""
          }
          onClick={() => create.mutate()}
        >
          {create.isPending ? "Adding…" : "Add bed"}
        </Button>
      </SectionCard>
    </div>
  )
}

/* ------------------------------------------------------------- admissions */

export function AdmissionBoard({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const admissions = useAdmissions(workspaceId)
  const stays = useStays(workspaceId)
  const refresh = useRefresh()
  const [notice, setNotice] = useState<string | null>(null)
  const [form, setForm] = useState({
    patientId: "",
    wardType: "general",
    priority: "planned",
    reason: "",
    wantedOn: "",
  })
  const [admitting, setAdmitting] = useState<string | null>(null)
  const [stayId, setStayId] = useState("")

  const request = useMutation({
    mutationFn: () =>
      frontDeskApi.requestAdmission({
        workspaceId,
        patientId: form.patientId,
        wardType: form.wardType,
        priority: form.priority,
        ...(form.reason.trim().length > 0
          ? { reason: form.reason.trim() }
          : {}),
        ...(form.wantedOn.length > 0 ? { wantedOn: form.wantedOn } : {}),
      }),
    onSuccess: () => {
      setForm({
        patientId: "",
        wardType: "general",
        priority: "planned",
        reason: "",
        wantedOn: "",
      })
      setNotice(
        "Admission requested. Approve it, then admit the patient to a stay."
      )
      refresh()
    },
  })

  const step = useMutation({
    mutationFn: (input: {
      id: string
      version: number
      step: string
      stayId?: string
    }) =>
      frontDeskApi.admissionStep(input.id, input.step, {
        workspaceId,
        version: input.version,
        ...(input.stayId === undefined ? {} : { stayId: input.stayId }),
      }),
    onSuccess: () => {
      setAdmitting(null)
      setStayId("")
      setNotice("Admission updated.")
      refresh()
    },
  })

  return (
    <div className="space-y-6">
      <SectionCard
        title="Admission requests"
        description="Requested → approved → admitted. Admission needs an open stay; approve creates nothing by itself."
      >
        <Notice error={step.error} notice={notice} />

        {admissions.isPending ? (
          <Loading />
        ) : admissions.isError ? (
          <Failed
            error={admissions.error}
            retry={() => void admissions.refetch()}
          />
        ) : admissions.data.data.length === 0 ? (
          <EmptyState
            icon="clipboard-check"
            title="No admission requests"
            description="Request one below when a patient needs a bed."
          />
        ) : (
          <ul className="space-y-3">
            {admissions.data.data.map((row) => {
              const id = text(row, "id")
              const version = Number(text(row, "version") || "1")
              const status = text(row, "status")

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {text(row, "patientName", "patientId")}
                    </p>
                    <Badge value={status} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {text(row, "wardType").replaceAll("_", " ")} ·{" "}
                    {text(row, "priority") || "planned"} · requested{" "}
                    {when(text(row, "createdAt", "requestedAt"))}
                  </p>
                  {text(row, "reason").length > 0 ? (
                    <p className="mt-1 text-sm">{text(row, "reason")}</p>
                  ) : null}

                  <div className="mt-2 flex flex-wrap gap-2">
                    {status === "requested" ? (
                      <>
                        <Button
                          disabled={step.isPending}
                          onClick={() =>
                            step.mutate({ id, version, step: "approve" })
                          }
                        >
                          Approve
                        </Button>
                        <Button
                          variant="outline"
                          disabled={step.isPending}
                          onClick={() =>
                            step.mutate({ id, version, step: "decline" })
                          }
                        >
                          Decline
                        </Button>
                      </>
                    ) : null}

                    {status === "approved" ? (
                      admitting === id ? (
                        <>
                          <NativeSelect
                            value={stayId}
                            onChange={(event) => setStayId(event.target.value)}
                            aria-label="Stay"
                          >
                            <NativeSelectOption value="">
                              Choose an open stay…
                            </NativeSelectOption>
                            {(stays.data?.data ?? []).map((stay) => (
                              <NativeSelectOption
                                key={text(stay, "id")}
                                value={text(stay, "id")}
                              >
                                {text(stay, "patientName", "patientId")}
                              </NativeSelectOption>
                            ))}
                          </NativeSelect>
                          <Button
                            disabled={step.isPending || stayId === ""}
                            onClick={() =>
                              step.mutate({
                                id,
                                version,
                                step: "admit",
                                stayId,
                              })
                            }
                          >
                            Confirm admit
                          </Button>
                          <Button
                            variant="outline"
                            onClick={() => setAdmitting(null)}
                          >
                            Cancel
                          </Button>
                        </>
                      ) : (
                        <>
                          <Button
                            variant="outline"
                            onClick={() => setAdmitting(id)}
                          >
                            Admit to a stay
                          </Button>
                          <Button
                            variant="outline"
                            disabled={step.isPending}
                            onClick={() =>
                              step.mutate({ id, version, step: "cancel" })
                            }
                          >
                            Cancel request
                          </Button>
                        </>
                      )
                    ) : null}
                  </div>
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard title="Request an admission">
        <div className="grid gap-3 sm:grid-cols-2">
          <FormField
            id="adm-patient"
            label="Patient id"
            hint="Taken from the patient's chart URL"
          >
            <Input
              id="adm-patient"
              value={form.patientId}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  patientId: event.target.value,
                }))
              }
            />
          </FormField>
          <FormField id="adm-ward" label="Ward type">
            <NativeSelect
              id="adm-ward"
              value={form.wardType}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  wardType: event.target.value,
                }))
              }
            >
              {wardTypes.map((value) => (
                <NativeSelectOption key={value} value={value}>
                  {value}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="adm-priority" label="Priority">
            <NativeSelect
              id="adm-priority"
              value={form.priority}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  priority: event.target.value,
                }))
              }
            >
              {admissionPriorities.map((value) => (
                <NativeSelectOption key={value} value={value}>
                  {value}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="adm-wanted" label="Wanted on (optional)">
            <Input
              id="adm-wanted"
              type="date"
              value={form.wantedOn}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  wantedOn: event.target.value,
                }))
              }
            />
          </FormField>
          <FormField id="adm-reason" label="Reason" className="sm:col-span-2">
            <Textarea
              id="adm-reason"
              value={form.reason}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  reason: event.target.value,
                }))
              }
            />
          </FormField>
        </div>

        <Notice error={request.error} notice={null} />

        <Button
          disabled={request.isPending || form.patientId === ""}
          onClick={() => request.mutate()}
        >
          {request.isPending ? "Requesting…" : "Request admission"}
        </Button>
      </SectionCard>
    </div>
  )
}

/* --------------------------------------------------------------- inpatients */

export function InpatientBoard({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const stays = useStays(workspaceId)
  const refresh = useRefresh()
  const [notice, setNotice] = useState<string | null>(null)
  const [form, setForm] = useState({
    patientId: "",
    facilityId: "",
    expectedDischargeOn: "",
  })
  const [discharging, setDischarging] = useState<string | null>(null)
  const [dischargeType, setDischargeType] = useState("home")

  const open = useMutation({
    mutationFn: () =>
      frontDeskApi.openStay({
        workspaceId,
        patientId: form.patientId,
        facilityId: form.facilityId,
        ...(form.expectedDischargeOn.length > 0
          ? { expectedDischargeOn: form.expectedDischargeOn }
          : {}),
      }),
    onSuccess: () => {
      setForm({ patientId: "", facilityId: "", expectedDischargeOn: "" })
      setNotice("Stay opened. Assign a bed from the beds board.")
      refresh()
    },
  })

  const discharge = useMutation({
    mutationFn: (input: { id: string; version: number }) =>
      frontDeskApi.stayStep(input.id, "discharge", {
        workspaceId,
        version: input.version,
        dischargeType,
      }),
    onSuccess: () => {
      setDischarging(null)
      setNotice("Patient discharged from the stay.")
      refresh()
    },
  })

  return (
    <div className="space-y-6">
      <SectionCard
        title="Inpatient stays"
        description="A stay is the hospital admission itself. It ends by discharge, which records a discharge type."
      >
        <Notice error={discharge.error} notice={notice} />

        {stays.isPending ? (
          <Loading />
        ) : stays.isError ? (
          <Failed error={stays.error} retry={() => void stays.refetch()} />
        ) : stays.data.data.length === 0 ? (
          <EmptyState
            icon="clipboard-check"
            title="No stays yet"
            description="Open a stay for an admitted patient."
          />
        ) : (
          <ul className="space-y-3">
            {stays.data.data.map((stay) => {
              const id = text(stay, "id")
              const version = Number(text(stay, "version") || "1")
              const status = text(stay, "status")

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {text(stay, "patientName", "patientId")}
                    </p>
                    <Badge value={status} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    Admitted {when(text(stay, "admittedAt", "createdAt"))}
                    {text(stay, "expectedDischargeOn").length > 0
                      ? ` · expected out ${text(stay, "expectedDischargeOn")}`
                      : ""}
                    {text(stay, "dischargeType").length > 0
                      ? ` · discharged ${text(stay, "dischargeType")}`
                      : ""}
                  </p>

                  {status === "active" ? (
                    <div className="mt-2 flex flex-wrap gap-2">
                      {discharging === id ? (
                        <>
                          <NativeSelect
                            value={dischargeType}
                            onChange={(event) =>
                              setDischargeType(event.target.value)
                            }
                            aria-label="Discharge type"
                          >
                            {dischargeTypes.map((value) => (
                              <NativeSelectOption key={value} value={value}>
                                {value}
                              </NativeSelectOption>
                            ))}
                          </NativeSelect>
                          <Button
                            disabled={discharge.isPending}
                            onClick={() => discharge.mutate({ id, version })}
                          >
                            {discharge.isPending
                              ? "Discharging…"
                              : "Confirm discharge"}
                          </Button>
                          <Button
                            variant="outline"
                            onClick={() => setDischarging(null)}
                          >
                            Cancel
                          </Button>
                        </>
                      ) : (
                        <Button
                          variant="outline"
                          onClick={() => setDischarging(id)}
                        >
                          Discharge
                        </Button>
                      )}
                    </div>
                  ) : null}
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard title="Open a stay">
        <div className="grid gap-3 sm:grid-cols-2">
          <FormField id="stay-patient" label="Patient id">
            <Input
              id="stay-patient"
              value={form.patientId}
              disabled={open.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  patientId: event.target.value,
                }))
              }
            />
          </FormField>
          <FacilityPicker
            value={form.facilityId}
            onChange={(next) =>
              setForm((current) => ({ ...current, facilityId: next }))
            }
          />
          <FormField id="stay-expected" label="Expected discharge (optional)">
            <Input
              id="stay-expected"
              type="date"
              value={form.expectedDischargeOn}
              disabled={open.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  expectedDischargeOn: event.target.value,
                }))
              }
            />
          </FormField>
        </div>

        <Notice error={open.error} notice={null} />

        <Button
          disabled={
            open.isPending || form.patientId === "" || form.facilityId === ""
          }
          onClick={() => open.mutate()}
        >
          {open.isPending ? "Opening…" : "Open stay"}
        </Button>
      </SectionCard>
    </div>
  )
}

/* ---------------------------------------------------------------- transfers */

export function TransferBoard({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const transfers = useTransfers(workspaceId)
  const stays = useStays(workspaceId)
  const wards = useWards(workspaceId)
  const refresh = useRefresh()
  const [notice, setNotice] = useState<string | null>(null)
  const [form, setForm] = useState({ stayId: "", toWardId: "", reason: "" })

  const request = useMutation({
    mutationFn: () =>
      frontDeskApi.requestTransfer({
        workspaceId,
        stayId: form.stayId,
        toWardId: form.toWardId,
        ...(form.reason.trim().length > 0
          ? { reason: form.reason.trim() }
          : {}),
      }),
    onSuccess: () => {
      setForm({ stayId: "", toWardId: "", reason: "" })
      setNotice(
        "Transfer requested. The receiving ward accepts it, then it completes."
      )
      refresh()
    },
  })

  const step = useMutation({
    mutationFn: (input: { id: string; step: string }) =>
      frontDeskApi.transferStep(input.id, input.step, { workspaceId }),
    onSuccess: () => {
      setNotice("Transfer updated.")
      refresh()
    },
  })

  return (
    <div className="space-y-6">
      <SectionCard
        title="Transfers"
        description="Requested → accepted → completed. A decline leaves the patient in the ward they are in."
      >
        <Notice error={step.error} notice={notice} />

        {transfers.isPending ? (
          <Loading />
        ) : transfers.isError ? (
          <Failed
            error={transfers.error}
            retry={() => void transfers.refetch()}
          />
        ) : transfers.data.data.length === 0 ? (
          <EmptyState
            icon="clipboard-check"
            title="No transfers"
            description="Request one when a patient has to move ward."
          />
        ) : (
          <ul className="space-y-3">
            {transfers.data.data.map((row) => {
              const id = text(row, "id")
              const status = text(row, "status")

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {text(row, "patientName", "stayId")}
                    </p>
                    <Badge value={status} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    Requested {when(text(row, "createdAt"))}
                    {text(row, "reason").length > 0
                      ? ` · ${text(row, "reason")}`
                      : ""}
                  </p>

                  <div className="mt-2 flex flex-wrap gap-2">
                    {status === "requested" ? (
                      <>
                        <Button
                          disabled={step.isPending}
                          onClick={() => step.mutate({ id, step: "accept" })}
                        >
                          Accept
                        </Button>
                        <Button
                          variant="outline"
                          disabled={step.isPending}
                          onClick={() => step.mutate({ id, step: "decline" })}
                        >
                          Decline
                        </Button>
                      </>
                    ) : null}
                    {status === "accepted" ? (
                      <Button
                        disabled={step.isPending}
                        onClick={() => step.mutate({ id, step: "complete" })}
                      >
                        Complete the move
                      </Button>
                    ) : null}
                    {status === "requested" || status === "accepted" ? (
                      <Button
                        variant="outline"
                        disabled={step.isPending}
                        onClick={() => step.mutate({ id, step: "cancel" })}
                      >
                        Cancel
                      </Button>
                    ) : null}
                  </div>
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard title="Request a transfer">
        <div className="grid gap-3 sm:grid-cols-2">
          <FormField id="tr-stay" label="Stay">
            <NativeSelect
              id="tr-stay"
              value={form.stayId}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  stayId: event.target.value,
                }))
              }
            >
              <NativeSelectOption value="">Choose a stay…</NativeSelectOption>
              {(stays.data?.data ?? []).map((stay) => (
                <NativeSelectOption
                  key={text(stay, "id")}
                  value={text(stay, "id")}
                >
                  {text(stay, "patientName", "patientId")}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="tr-ward" label="To ward">
            <NativeSelect
              id="tr-ward"
              value={form.toWardId}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  toWardId: event.target.value,
                }))
              }
            >
              <NativeSelectOption value="">Choose a ward…</NativeSelectOption>
              {(wards.data?.data ?? []).map((ward) => (
                <NativeSelectOption
                  key={text(ward, "id")}
                  value={text(ward, "id")}
                >
                  {text(ward, "name")} · {text(ward, "code")}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>
          <FormField id="tr-reason" label="Reason" className="sm:col-span-2">
            <Textarea
              id="tr-reason"
              value={form.reason}
              disabled={request.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  reason: event.target.value,
                }))
              }
            />
          </FormField>
        </div>

        <Notice error={request.error} notice={null} />

        <Button
          disabled={
            request.isPending || form.stayId === "" || form.toWardId === ""
          }
          onClick={() => request.mutate()}
        >
          {request.isPending ? "Requesting…" : "Request transfer"}
        </Button>
      </SectionCard>
    </div>
  )
}

/* ---------------------------------------------------------------- discharge */

export function DischargeBoard({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const summaries = useSummaries(workspaceId)
  const stays = useStays(workspaceId)
  const refresh = useRefresh()
  const [notice, setNotice] = useState<string | null>(null)
  const [form, setForm] = useState({
    stayId: "",
    summary: "",
    followUpText: "",
  })

  const write = useMutation({
    mutationFn: () =>
      frontDeskApi.writeSummary({
        workspaceId,
        stayId: form.stayId,
        summary: form.summary.trim(),
        ...(form.followUpText.trim().length > 0
          ? { followUpText: form.followUpText.trim() }
          : {}),
      }),
    onSuccess: () => {
      setForm({ stayId: "", summary: "", followUpText: "" })
      setNotice(
        "Discharge summary written. Approve it before the patient leaves."
      )
      refresh()
    },
  })

  const approve = useMutation({
    mutationFn: (input: { id: string; version: number }) =>
      frontDeskApi.approveSummary(input.id, {
        workspaceId,
        version: input.version,
      }),
    onSuccess: () => {
      setNotice("Discharge summary approved.")
      refresh()
    },
  })

  return (
    <div className="space-y-6">
      <SectionCard
        title="Discharge summaries"
        description="Written while the patient is still in, then approved. Discharging the stay is a separate step on the inpatient board."
      >
        <Notice error={approve.error} notice={notice} />

        {summaries.isPending ? (
          <Loading />
        ) : summaries.isError ? (
          <Failed
            error={summaries.error}
            retry={() => void summaries.refetch()}
          />
        ) : summaries.data.data.length === 0 ? (
          <EmptyState
            icon="file-text"
            title="No discharge summaries"
            description="Write one below before the patient leaves."
          />
        ) : (
          <ul className="space-y-3">
            {summaries.data.data.map((row) => {
              const id = text(row, "id")
              const version = Number(text(row, "version") || "1")
              const status = text(row, "status")

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {text(row, "patientName", "stayId")}
                    </p>
                    <Badge value={status || "draft"} />
                  </div>
                  <p className="mt-1 text-sm">{text(row, "summary")}</p>
                  {text(row, "followUpText").length > 0 ? (
                    <p className="mt-1 text-xs text-muted-foreground">
                      Follow up: {text(row, "followUpText")}
                    </p>
                  ) : null}

                  {status !== "approved" ? (
                    <div className="mt-2">
                      <Button
                        disabled={approve.isPending}
                        onClick={() => approve.mutate({ id, version })}
                      >
                        {approve.isPending ? "Approving…" : "Approve summary"}
                      </Button>
                    </div>
                  ) : null}
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard title="Write a discharge summary">
        <div className="space-y-3">
          <FormField id="ds-stay" label="Stay">
            <NativeSelect
              id="ds-stay"
              value={form.stayId}
              disabled={write.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  stayId: event.target.value,
                }))
              }
            >
              <NativeSelectOption value="">Choose a stay…</NativeSelectOption>
              {(stays.data?.data ?? []).map((stay) => (
                <NativeSelectOption
                  key={text(stay, "id")}
                  value={text(stay, "id")}
                >
                  {text(stay, "patientName", "patientId")}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </FormField>

          <FormField id="ds-summary" label="Summary">
            <Textarea
              id="ds-summary"
              className="min-h-40"
              value={form.summary}
              disabled={write.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  summary: event.target.value,
                }))
              }
              placeholder="What happened, what was found, and what was done."
            />
          </FormField>

          <FormField id="ds-followup" label="Follow-up (optional)">
            <Textarea
              id="ds-followup"
              value={form.followUpText}
              disabled={write.isPending}
              onChange={(event) =>
                setForm((current) => ({
                  ...current,
                  followUpText: event.target.value,
                }))
              }
            />
          </FormField>
        </div>

        <Notice error={write.error} notice={null} />

        <Button
          disabled={
            write.isPending || form.stayId === "" || form.summary.trim() === ""
          }
          onClick={() => write.mutate()}
        >
          {write.isPending ? "Writing…" : "Write summary"}
        </Button>
      </SectionCard>
    </div>
  )
}

/** One admission request in full, for its detail page. */
export function AdmissionDetail({
  workspaceId,
  admissionId,
}: {
  readonly workspaceId: string
  readonly admissionId: string
}) {
  const admissions = useAdmissions(workspaceId)
  const row = admissions.data?.data.find(
    (item) => text(item, "id") === admissionId
  )

  return (
    <SectionCard title="Admission request">
      {admissions.isPending ? (
        <Loading />
      ) : admissions.isError ? (
        <Failed
          error={admissions.error}
          retry={() => void admissions.refetch()}
        />
      ) : row === undefined ? (
        <p className="text-sm text-muted-foreground">
          This request was not in the list the API returned. It may belong to
          another workspace, or you may not have access.
        </p>
      ) : (
        <DetailList
          items={[
            { label: "Patient", value: text(row, "patientName", "patientId") },
            { label: "Status", value: statusWord(text(row, "status")) },
            { label: "Ward type", value: text(row, "wardType") },
            { label: "Priority", value: text(row, "priority") || "planned" },
            { label: "Wanted on", value: text(row, "wantedOn") || "Not set" },
            { label: "Reason", value: text(row, "reason") || "None recorded" },
            { label: "Requested", value: when(text(row, "createdAt")) },
            { label: "Record version", value: text(row, "version") },
          ]}
        />
      )}
    </SectionCard>
  )
}
