"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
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
import { CorrectionPanel } from "@/features/clinical-records"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

export interface CareRecord {
  readonly id: string
  readonly status: string
  readonly version: number
  readonly createdAt: string | null
}

export interface OrderItem {
  readonly id: string
  readonly testId: string
  readonly testName: string
  readonly specimenType: string | null
}

export const orderPriorities = ["routine", "urgent", "stat"] as const

export type OrderPriority = (typeof orderPriorities)[number]

export const orderPriorityLabels: Readonly<Record<OrderPriority, string>> = {
  routine: "Routine",
  urgent: "Urgent",
  stat: "STAT",
}

export interface DiagnosticOrder extends CareRecord {
  readonly patientId: string
  readonly workspaceId: string
  readonly professionalId: string
  readonly testName: string
  readonly items: readonly OrderItem[]
  readonly performingWorkspaceId: string | null
  readonly priority: OrderPriority
  readonly clinicalReason: string | null
  readonly resultId: string | null
}

export interface TestOffer {
  readonly id: string
  readonly code: string
  readonly name: string
  readonly specimenType: string | null
  readonly status: string
}

export interface Specimen extends CareRecord {
  readonly orderId: string
  readonly orderItemId: string
  readonly testName: string
  readonly patientId: string
  readonly workspaceId: string
  readonly accessionNumber: string | null
  readonly specimenType: string | null
  readonly collectedAt: string | null
  readonly receivedAt: string | null
  readonly reasonCode: string | null
}

export interface LaboratoryWork extends CareRecord {
  readonly orderId: string
  readonly orderItemId: string
  readonly testName: string
  readonly patientId: string
  readonly workspaceId: string
  readonly specimenId: string | null
  readonly bench: string | null
  readonly startedAt: string | null
  readonly finishedAt: string | null
}

export interface DiagnosticReport extends CareRecord {
  readonly orderId: string | null
  readonly title?: string
  readonly conclusion?: string | null
  readonly reportStatus?: string
  readonly issuedAt?: string | null
  readonly patientId?: string
}

interface ListPage<T> {
  readonly data: readonly T[]
}

type Query = Record<string, string | number | undefined>

/* -------------------------------------------------------------------- api */

function url(path: string): string {
  return `${ROOT}/${path}`
}

export const diagnosticsApi = {
  orders(query: Query) {
    return providerRequests.get<ListPage<DiagnosticOrder>>(
      url("diagnostic-orders"),
      { query }
    )
  },
  order(id: string) {
    return providerRequests.get<DiagnosticOrder>(
      url(`diagnostic-orders/${encodeURIComponent(id)}`)
    )
  },
  createOrder(body: Record<string, unknown>) {
    return providerRequests.request("POST", url("diagnostic-orders"), { body })
  },
  cancelOrder(id: string, version: number) {
    return providerRequests.request(
      "POST",
      url(`diagnostic-orders/${encodeURIComponent(id)}/cancel`),
      { body: { version } }
    )
  },
  tests() {
    return providerRequests.get<ListPage<TestOffer>>(url("test-catalog"), {
      query: { perPage: 100 },
    })
  },
  specimens(query: Query) {
    return providerRequests.get<ListPage<Specimen>>(
      url("diagnostics/specimen-management"),
      { query }
    )
  },
  createSpecimen(body: Record<string, unknown>) {
    return providerRequests.request(
      "POST",
      url("diagnostics/specimen-management"),
      { body }
    )
  },
  specimenStep(id: string, step: string, body: Record<string, unknown>) {
    return providerRequests.request(
      "POST",
      url(`diagnostics/specimen-management/${encodeURIComponent(id)}/${step}`),
      { body }
    )
  },
  laboratory(query: Query) {
    return providerRequests.get<ListPage<LaboratoryWork>>(
      url("diagnostics/laboratory"),
      { query }
    )
  },
  laboratoryStep(id: string, step: string, body: Record<string, unknown>) {
    return providerRequests.request(
      "POST",
      url(`diagnostics/laboratory/${encodeURIComponent(id)}/${step}`),
      { body }
    )
  },
  results(query: Query) {
    return providerRequests.get<ListPage<DiagnosticReport>>(
      url("diagnostic-results"),
      { query }
    )
  },
  recordObservations(body: Record<string, unknown>) {
    return providerRequests.request("POST", url("observations"), { body })
  },
  createReport(body: Record<string, unknown>) {
    return providerRequests.request("POST", url("diagnostic-results"), { body })
  },
}

/* ------------------------------------------------------------------ hooks */

const KEY = ["provider", "diagnostics"] as const

export function useOrders(workspaceId: string, patientId?: string) {
  return useQuery({
    queryKey: [...KEY, "orders", workspaceId, patientId ?? "all"],
    queryFn: () => diagnosticsApi.orders({ workspaceId, patientId }),
    enabled: workspaceId.length > 0,
  })
}

export function useOrder(orderId: string, workspaceId: string) {
  return useQuery({
    queryKey: [...KEY, "order", orderId, workspaceId],
    queryFn: () => diagnosticsApi.order(orderId),
    enabled: orderId.length > 0 && workspaceId.length > 0,
  })
}

export function useTests(workspaceId: string) {
  return useQuery({
    queryKey: [...KEY, "tests", workspaceId],
    queryFn: () => diagnosticsApi.tests(),
    enabled: workspaceId.length > 0,
  })
}

export function useSpecimens(workspaceId: string, orderId?: string) {
  return useQuery({
    queryKey: [...KEY, "specimens", workspaceId, orderId ?? "all"],
    queryFn: () => diagnosticsApi.specimens({ workspaceId, orderId }),
    enabled: workspaceId.length > 0,
  })
}

export function useLaboratory(workspaceId: string) {
  return useQuery({
    queryKey: [...KEY, "laboratory", workspaceId],
    queryFn: () => diagnosticsApi.laboratory({ workspaceId }),
    enabled: workspaceId.length > 0,
  })
}

export function useReports(workspaceId: string, patientId?: string) {
  return useQuery({
    queryKey: [...KEY, "reports", workspaceId, patientId ?? "all"],
    queryFn: () => diagnosticsApi.results({ workspaceId, patientId }),
    enabled: workspaceId.length > 0,
  })
}

function useRefresh() {
  const client = useQueryClient()

  return () => client.invalidateQueries({ queryKey: KEY })
}

/* ---------------------------------------------------------------- helpers */

export function when(value: string | null | undefined): string {
  if (value === null || value === undefined) {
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

export function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "The change was not saved."
}

export function Notice({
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

export function Loading({ label = "Loading…" }: { readonly label?: string }) {
  return <p className="text-sm text-muted-foreground">{label}</p>
}

export function Failed({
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
  ordered: "Ordered",
  reported: "Reported",
  cancelled: "Cancelled",
  pending: "Pending",
  collected: "Collected",
  in_transit: "In transit",
  received: "Received",
  rejected: "Rejected",
  stored: "Stored",
  disposed: "Disposed",
  in_progress: "In progress",
  submitted: "Awaiting review",
  completed: "Completed",
  active: "Active",
}

export function statusWord(status: string): string {
  return statusWords[status] ?? status.replaceAll("_", " ")
}

/* ------------------------------------------------------------- order form */

/**
 * Places a test order from the catalogue.
 *
 * The server takes `items[{testId}]`; a free-text `testName` is only for a test
 * that is not on the list, so this form always uses the catalogue.
 */
export function OrderForm({
  workspaceId,
  patientId,
  onPlaced,
}: {
  readonly workspaceId: string
  readonly patientId: string
  readonly onPlaced?: (id: string) => void
}) {
  const tests = useTests(workspaceId)
  const [chosen, setChosen] = useState<string[]>([])
  const [priority, setPriority] = useState<OrderPriority>("routine")
  const [reason, setReason] = useState("")
  const [notice, setNotice] = useState<string | null>(null)
  const place = useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      diagnosticsApi.createOrder(body),
    onSuccess: (result) => {
      setChosen([])
      setReason("")
      setNotice("Order placed. A specimen can now be taken against each item.")
      if (typeof result === "object" && result !== null && "id" in result) {
        const id = (result as { id?: unknown }).id
        if (typeof id === "string") {
          onPlaced?.(id)
        }
      }
    },
  })

  if (tests.isPending) {
    return (
      <SectionCard title="Order a test">
        <Loading label="Loading the test catalogue…" />
      </SectionCard>
    )
  }

  if (tests.isError) {
    return (
      <SectionCard title="Order a test">
        <Failed error={tests.error} retry={() => void tests.refetch()} />
      </SectionCard>
    )
  }

  const offers = tests.data.data.filter((test) => test.status === "active")

  function toggle(id: string): void {
    setChosen((current) =>
      current.includes(id)
        ? current.filter((value) => value !== id)
        : [...current, id]
    )
  }

  const trimmed = reason.trim()

  return (
    <SectionCard
      title="Order a test"
      description="Pick from the catalogue. Each item becomes one specimen and one laboratory step."
    >
      {offers.length === 0 ? (
        <EmptyState
          icon="activity"
          title="No active tests in the catalogue"
          description="Add a test to the catalogue before ordering one."
        />
      ) : (
        <ul className="space-y-2">
          {offers.map((test) => (
            <li key={test.id}>
              <label className="flex items-start gap-2 text-sm">
                <Checkbox
                  className="mt-1"
                  checked={chosen.includes(test.id)}
                  disabled={place.isPending || chosen.length >= 20}
                  onCheckedChange={() => toggle(test.id)}
                />
                <span>
                  <span className="font-medium">{test.name}</span>{" "}
                  <span className="text-xs text-muted-foreground">
                    {test.code}
                    {test.specimenType === null
                      ? ""
                      : ` · ${test.specimenType}`}
                  </span>
                </span>
              </label>
            </li>
          ))}
        </ul>
      )}

      <div className="grid gap-3 sm:grid-cols-2">
        <FormField id="order-priority" label="Priority">
          <NativeSelect
            id="order-priority"
            value={priority}
            disabled={place.isPending}
            onChange={(event) =>
              setPriority(event.target.value as OrderPriority)
            }
          >
            {orderPriorities.map((value) => (
              <NativeSelectOption key={value} value={value}>
                {orderPriorityLabels[value]}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField
          id="order-reason"
          label="Clinical reason (optional)"
          className="sm:col-span-2"
        >
          <Textarea
            id="order-reason"
            value={reason}
            disabled={place.isPending}
            onChange={(event) => setReason(event.target.value)}
            placeholder="e.g. Fever for four days, rule out dengue."
          />
        </FormField>
      </div>

      <Notice error={place.error} notice={notice} />

      <Button
        disabled={place.isPending || chosen.length === 0}
        onClick={() =>
          place.mutate({
            workspaceId,
            patientId,
            priority,
            items: chosen.map((testId) => ({ testId })),
            ...(trimmed.length > 0 ? { clinicalReason: trimmed } : {}),
          })
        }
      >
        {place.isPending ? "Placing…" : `Place order (${chosen.length})`}
      </Button>
    </SectionCard>
  )
}

/* -------------------------------------------------------------- order list */

export function OrderBoard({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId?: string
}) {
  const orders = useOrders(workspaceId, patientId)

  if (orders.isPending) {
    return (
      <SectionCard title="Test orders">
        <Loading />
      </SectionCard>
    )
  }

  if (orders.isError) {
    return (
      <SectionCard title="Test orders">
        <Failed error={orders.error} retry={() => void orders.refetch()} />
      </SectionCard>
    )
  }

  const data = orders.data.data

  return (
    <SectionCard title="Test orders">
      {data.length === 0 ? (
        <EmptyState
          icon="clipboard-check"
          title="No orders yet"
          description="A test ordered for a patient will be listed here."
        />
      ) : (
        <ul className="space-y-3">
          {data.map((order) => (
            <li
              key={order.id}
              className="rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <Link
                  href={`/w/${encodeURIComponent(workspaceId)}/diagnostics/orders/${encodeURIComponent(order.id)}`}
                  className="text-sm font-semibold text-primary hover:underline"
                >
                  {order.testName || `${order.items.length} tests`}
                </Link>
                <p className="text-xs text-muted-foreground">
                  {statusWord(order.status)} ·{" "}
                  {orderPriorityLabels[order.priority]} ·{" "}
                  {when(order.createdAt)}
                </p>
              </div>
              {order.items.length > 0 ? (
                <p className="mt-1 text-sm">
                  {order.items.map((item) => item.testName).join(", ")}
                </p>
              ) : null}
              {order.clinicalReason === null ? null : (
                <p className="mt-1 text-xs text-muted-foreground">
                  {order.clinicalReason}
                </p>
              )}
            </li>
          ))}
        </ul>
      )}
    </SectionCard>
  )
}

/* ------------------------------------------------------------ order detail */

export function OrderDetail({
  workspaceId,
  orderId,
}: {
  readonly workspaceId: string
  readonly orderId: string
}) {
  const order = useOrder(orderId, workspaceId)
  const specimens = useSpecimens(workspaceId, orderId)
  const refresh = useRefresh()
  const [confirming, setConfirming] = useState(false)
  const cancel = useMutation({
    mutationFn: (version: number) =>
      diagnosticsApi.cancelOrder(orderId, version),
    onSuccess: refresh,
  })
  const [makingFor, setMakingFor] = useState<string | null>(null)
  const [notice, setNotice] = useState<string | null>(null)
  const take = useMutation({
    mutationFn: (input: { orderItemId: string; specimenType: string | null }) =>
      diagnosticsApi.createSpecimen({
        workspaceId,
        orderItemId: input.orderItemId,
        ...(input.specimenType === null
          ? {}
          : { specimenType: input.specimenType }),
      }),
    onSuccess: () => {
      setMakingFor(null)
      setNotice("Specimen recorded. Collect it, then receive it at the lab.")
      refresh()
    },
  })

  if (order.isPending) {
    return (
      <SectionCard title="Order">
        <Loading />
      </SectionCard>
    )
  }

  if (order.isError) {
    return (
      <SectionCard title="Order">
        <Failed error={order.error} retry={() => void order.refetch()} />
      </SectionCard>
    )
  }

  const data = order.data
  const closed = data.status === "cancelled" || data.status === "reported"
  const taken = new Set(
    (specimens.data?.data ?? []).map((specimen) => specimen.orderItemId)
  )

  return (
    <div className="space-y-6">
      <SectionCard title="Order">
        <DetailList
          items={[
            { label: "Status", value: statusWord(data.status) },
            { label: "Priority", value: orderPriorityLabels[data.priority] },
            { label: "Placed", value: when(data.createdAt) },
            {
              label: "Clinical reason",
              value: data.clinicalReason ?? "None recorded",
            },
            { label: "Record version", value: String(data.version) },
          ]}
        />

        <Link
          href={`/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(data.patientId)}`}
          className="text-sm font-semibold text-primary hover:underline"
        >
          Open the patient&rsquo;s chart
        </Link>

        {closed ? (
          <p className="text-sm text-muted-foreground">
            {data.status === "cancelled"
              ? "This order is cancelled. Nothing more happens to it."
              : "This order has a final report. A correction is an amendment."}
          </p>
        ) : (
          <div className="space-y-2">
            <Notice
              error={cancel.error}
              notice={cancel.isSuccess ? "Order cancelled." : null}
            />
            {confirming ? (
              <div className="flex flex-wrap gap-2">
                <Button
                  disabled={cancel.isPending}
                  onClick={() =>
                    cancel.mutate(data.version, {
                      onSettled: () => setConfirming(false),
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
                Cancel order
              </Button>
            )}
          </div>
        )}
      </SectionCard>

      <SectionCard
        title="Items and specimens"
        description="One specimen per item. The laboratory works from the specimen."
      >
        <Notice error={take.error} notice={notice} />

        <ul className="space-y-3">
          {data.items.map((item) => {
            const has = taken.has(item.id)

            return (
              <li
                key={item.id}
                className="space-y-2 rounded-md border border-border p-4"
              >
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                  <p className="text-sm font-semibold">{item.testName}</p>
                  <p className="text-xs text-muted-foreground">
                    {item.specimenType ?? "No specimen type set"}
                  </p>
                </div>

                {has ? (
                  <p className="text-xs text-muted-foreground">
                    A specimen exists for this item.
                  </p>
                ) : closed ? null : makingFor === item.id ? (
                  <div className="flex flex-wrap gap-2">
                    <Button
                      disabled={take.isPending}
                      onClick={() =>
                        take.mutate({
                          orderItemId: item.id,
                          specimenType: item.specimenType,
                        })
                      }
                    >
                      {take.isPending ? "Recording…" : "Record the specimen"}
                    </Button>
                    <Button
                      variant="outline"
                      onClick={() => setMakingFor(null)}
                    >
                      Cancel
                    </Button>
                  </div>
                ) : (
                  <Button
                    variant="outline"
                    onClick={() => setMakingFor(item.id)}
                  >
                    Take specimen
                  </Button>
                )}
              </li>
            )
          })}
        </ul>
      </SectionCard>

      {closed ? null : (
        <ResultForm
          workspaceId={workspaceId}
          patientId={data.patientId}
          orderId={data.id}
          orderVersion={data.version}
          onDone={refresh}
        />
      )}

      <SectionCard title="Specimens of this order">
        {specimens.isPending ? (
          <Loading />
        ) : specimens.isError ? (
          <Failed
            error={specimens.error}
            retry={() => void specimens.refetch()}
          />
        ) : specimens.data.data.length === 0 ? (
          <p className="text-sm text-muted-foreground">
            No specimen recorded yet.
          </p>
        ) : (
          <SpecimenList
            workspaceId={workspaceId}
            specimens={specimens.data.data}
          />
        )}
      </SectionCard>
    </div>
  )
}

/* ----------------------------------------------------------- specimen list */

function SpecimenList({
  workspaceId,
  specimens,
}: {
  readonly workspaceId: string
  readonly specimens: readonly Specimen[]
}) {
  const refresh = useRefresh()
  const [busy, setBusy] = useState<string | null>(null)
  const [notice, setNotice] = useState<string | null>(null)
  const step = useMutation({
    mutationFn: (input: { id: string; step: string }) =>
      diagnosticsApi.specimenStep(input.id, input.step, { workspaceId }),
    onSuccess: () => {
      setBusy(null)
      setNotice("Specimen updated.")
      refresh()
    },
    onError: () => setBusy(null),
  })

  return (
    <div className="space-y-3">
      <Notice error={step.error} notice={notice} />

      <ul className="space-y-3">
        {specimens.map((specimen) => {
          const closed =
            specimen.status === "rejected" || specimen.status === "disposed"

          return (
            <li
              key={specimen.id}
              className="space-y-2 rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <p className="text-sm font-semibold">
                  {specimen.testName}
                  {specimen.accessionNumber === null
                    ? ""
                    : ` · ${specimen.accessionNumber}`}
                </p>
                <p className="text-xs text-muted-foreground">
                  {statusWord(specimen.status)}
                  {specimen.specimenType === null
                    ? ""
                    : ` · ${specimen.specimenType}`}
                </p>
              </div>
              <p className="text-xs text-muted-foreground">
                Collected {when(specimen.collectedAt)} · Received{" "}
                {when(specimen.receivedAt)}
                {specimen.reasonCode === null
                  ? ""
                  : ` · ${specimen.reasonCode}`}
              </p>

              {closed ? null : (
                <div className="flex flex-wrap gap-2">
                  {specimen.collectedAt === null ? (
                    <Button
                      disabled={step.isPending && busy === specimen.id}
                      onClick={() => {
                        setBusy(specimen.id)
                        step.mutate({ id: specimen.id, step: "collect" })
                      }}
                    >
                      Collect
                    </Button>
                  ) : null}
                  {specimen.collectedAt !== null &&
                  specimen.receivedAt === null ? (
                    <>
                      <Button
                        disabled={step.isPending && busy === specimen.id}
                        onClick={() => {
                          setBusy(specimen.id)
                          step.mutate({ id: specimen.id, step: "receive" })
                        }}
                      >
                        Receive at the lab
                      </Button>
                      <Button
                        variant="outline"
                        disabled={step.isPending && busy === specimen.id}
                        onClick={() => {
                          setBusy(specimen.id)
                          step.mutate({ id: specimen.id, step: "reject" })
                        }}
                      >
                        Reject
                      </Button>
                    </>
                  ) : null}
                  <Button
                    variant="outline"
                    disabled={step.isPending && busy === specimen.id}
                    onClick={() => {
                      setBusy(specimen.id)
                      step.mutate({ id: specimen.id, step: "discard" })
                    }}
                  >
                    Discard
                  </Button>
                </div>
              )}
            </li>
          )
        })}
      </ul>
    </div>
  )
}

/** The laboratory bench: specimens that arrived and their work. */
export function SpecimenBoard({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const specimens = useSpecimens(workspaceId)

  if (specimens.isPending) {
    return (
      <SectionCard title="Specimens">
        <Loading />
      </SectionCard>
    )
  }

  if (specimens.isError) {
    return (
      <SectionCard title="Specimens">
        <Failed
          error={specimens.error}
          retry={() => void specimens.refetch()}
        />
      </SectionCard>
    )
  }

  return (
    <SectionCard
      title="Specimens"
      description="Every specimen this workspace holds, with the step it is waiting for."
    >
      {specimens.data.data.length === 0 ? (
        <EmptyState
          icon="activity"
          title="No specimens"
          description="A specimen taken against an ordered test will appear here."
        />
      ) : (
        <SpecimenList
          workspaceId={workspaceId}
          specimens={specimens.data.data}
        />
      )}
    </SectionCard>
  )
}

/* ------------------------------------------------------------ lab worklist */

export function LaboratoryBoard({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const work = useLaboratory(workspaceId)
  const refresh = useRefresh()
  const [notice, setNotice] = useState<string | null>(null)
  const step = useMutation({
    mutationFn: (input: { id: string; step: string }) =>
      diagnosticsApi.laboratoryStep(input.id, input.step, { workspaceId }),
    onSuccess: () => {
      setNotice("Laboratory work updated.")
      refresh()
    },
  })

  if (work.isPending) {
    return (
      <SectionCard title="Laboratory work">
        <Loading />
      </SectionCard>
    )
  }

  if (work.isError) {
    return (
      <SectionCard title="Laboratory work">
        <Failed error={work.error} retry={() => void work.refetch()} />
      </SectionCard>
    )
  }

  return (
    <SectionCard
      title="Laboratory work"
      description="Start the work, submit it for review, then complete it."
    >
      <Notice error={step.error} notice={notice} />

      {work.data.data.length === 0 ? (
        <EmptyState
          icon="clipboard-check"
          title="No laboratory work"
          description="A received specimen becomes laboratory work here."
        />
      ) : (
        <ul className="space-y-3">
          {work.data.data.map((item) => (
            <li
              key={item.id}
              className="rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <p className="text-sm font-semibold">{item.testName}</p>
                <p className="text-xs text-muted-foreground">
                  {statusWord(item.status)}
                  {item.bench === null ? "" : ` · ${item.bench}`}
                </p>
              </div>
              <p className="mt-1 text-xs text-muted-foreground">
                Started {when(item.startedAt)} · Finished{" "}
                {when(item.finishedAt)}
              </p>

              <div className="mt-2 flex flex-wrap gap-2">
                {item.startedAt === null ? (
                  <Button
                    disabled={step.isPending}
                    onClick={() => step.mutate({ id: item.id, step: "start" })}
                  >
                    Start
                  </Button>
                ) : null}
                {item.startedAt !== null && item.finishedAt === null ? (
                  <>
                    <Button
                      disabled={step.isPending}
                      onClick={() =>
                        step.mutate({ id: item.id, step: "submit-review" })
                      }
                    >
                      Submit for review
                    </Button>
                    <Button
                      variant="outline"
                      disabled={step.isPending}
                      onClick={() =>
                        step.mutate({ id: item.id, step: "complete" })
                      }
                    >
                      Complete
                    </Button>
                  </>
                ) : null}
              </div>
            </li>
          ))}
        </ul>
      )}
    </SectionCard>
  )
}

/* ------------------------------------------------------- result / report */

interface ValueRow {
  readonly display: string
  readonly value: string
  readonly unit: string
}

function blankValue(): ValueRow {
  return { display: "", value: "", unit: "" }
}

/**
 * Records a report against an order.
 *
 * The server wants `observationIds`, so each measured value is written as an
 * observation first and the report then references those ids. That is the real
 * two-step the API enforces; nothing here is simulated.
 */
export function ResultForm({
  workspaceId,
  patientId,
  orderId,
  orderVersion,
  onDone,
}: {
  readonly workspaceId: string
  readonly patientId: string
  readonly orderId: string
  readonly orderVersion: number
  readonly onDone?: () => void
}) {
  const [rows, setRows] = useState<ValueRow[]>([blankValue()])
  const [title, setTitle] = useState("")
  const [conclusion, setConclusion] = useState("")
  const [final, setFinal] = useState(true)
  const [notice, setNotice] = useState<string | null>(null)
  const save = useMutation({
    mutationFn: async () => {
      const filled = rows.filter(
        (row) => row.display.trim().length > 0 && row.value.trim().length > 0
      )
      const ids: string[] = []

      for (const row of filled) {
        const created = await diagnosticsApi.recordObservations({
          patientId,
          workspaceId,
          eventAt: new Date().toISOString(),
          display: row.display.trim(),
          valueKind: "text",
          value: row.value.trim(),
          ...(row.unit.trim().length > 0 ? { unit: row.unit.trim() } : {}),
        })
        if (
          typeof created === "object" &&
          created !== null &&
          "id" in created
        ) {
          const id = (created as { id?: unknown }).id
          if (typeof id === "string") {
            ids.push(id)
          }
        }
      }

      return diagnosticsApi.createReport({
        patientId,
        workspaceId,
        eventAt: new Date().toISOString(),
        orderId,
        orderVersion,
        title: title.trim(),
        reportStatus: final ? "final" : "preliminary",
        observationIds: ids,
        ...(conclusion.trim().length > 0
          ? { conclusion: conclusion.trim() }
          : {}),
      })
    },
    onSuccess: () => {
      setRows([blankValue()])
      setTitle("")
      setConclusion("")
      setNotice(
        final
          ? "Final report recorded. The order is now reported."
          : "Preliminary report recorded. The order stays ordered until a final report."
      )
      onDone?.()
    },
  })

  const filled = rows.filter(
    (row) => row.display.trim().length > 0 && row.value.trim().length > 0
  )

  return (
    <SectionCard
      title="Record the result"
      description="Each value is stored as an observation; the report references them."
    >
      <div className="space-y-3">
        {rows.map((row, index) => (
          <div key={index} className="grid gap-3 sm:grid-cols-3">
            <FormField id={`value-name-${index}`} label="What was measured">
              <Input
                id={`value-name-${index}`}
                value={row.display}
                disabled={save.isPending}
                onChange={(event) =>
                  setRows((current) =>
                    current.map((item, at) =>
                      at === index
                        ? { ...item, display: event.target.value }
                        : item
                    )
                  )
                }
                placeholder="e.g. Haemoglobin"
              />
            </FormField>
            <FormField id={`value-value-${index}`} label="Value">
              <Input
                id={`value-value-${index}`}
                value={row.value}
                disabled={save.isPending}
                onChange={(event) =>
                  setRows((current) =>
                    current.map((item, at) =>
                      at === index
                        ? { ...item, value: event.target.value }
                        : item
                    )
                  )
                }
                placeholder="e.g. 11.2"
              />
            </FormField>
            <FormField id={`value-unit-${index}`} label="Unit">
              <Input
                id={`value-unit-${index}`}
                value={row.unit}
                disabled={save.isPending}
                onChange={(event) =>
                  setRows((current) =>
                    current.map((item, at) =>
                      at === index
                        ? { ...item, unit: event.target.value }
                        : item
                    )
                  )
                }
                placeholder="e.g. g/dL"
              />
            </FormField>
          </div>
        ))}
      </div>

      <Button
        variant="outline"
        disabled={save.isPending || rows.length >= 50}
        onClick={() => setRows((current) => [...current, blankValue()])}
      >
        Add another value
      </Button>

      <FormField id="report-title" label="Report title">
        <Input
          id="report-title"
          value={title}
          disabled={save.isPending}
          onChange={(event) => setTitle(event.target.value)}
          placeholder="e.g. Complete blood count"
        />
      </FormField>

      <FormField id="report-conclusion" label="Conclusion (optional)">
        <Textarea
          id="report-conclusion"
          value={conclusion}
          disabled={save.isPending}
          onChange={(event) => setConclusion(event.target.value)}
        />
      </FormField>

      <FormField id="report-final" label="Final or preliminary">
        <NativeSelect
          id="report-final"
          value={final ? "final" : "preliminary"}
          disabled={save.isPending}
          onChange={(event) => setFinal(event.target.value === "final")}
        >
          <NativeSelectOption value="final">
            Final — answers the order
          </NativeSelectOption>
          <NativeSelectOption value="preliminary">
            Preliminary — order stays open
          </NativeSelectOption>
        </NativeSelect>
      </FormField>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={
          save.isPending || title.trim().length === 0 || filled.length === 0
        }
        onClick={() => save.mutate()}
      >
        {save.isPending ? "Recording…" : "Record report"}
      </Button>
      <p className="text-xs text-muted-foreground">
        A final report moves the order to reported. A preliminary one is stored
        but leaves the order ordered — the server refuses nothing else.
      </p>
    </SectionCard>
  )
}

export function ResultBoard({
  workspaceId,
  patientId,
}: {
  readonly workspaceId: string
  readonly patientId?: string
}) {
  const reports = useReports(workspaceId, patientId)

  if (reports.isPending) {
    return (
      <SectionCard title="Reports">
        <Loading />
      </SectionCard>
    )
  }

  if (reports.isError) {
    return (
      <SectionCard title="Reports">
        <Failed error={reports.error} retry={() => void reports.refetch()} />
      </SectionCard>
    )
  }

  return (
    <SectionCard title="Reports">
      {reports.data.data.length === 0 ? (
        <EmptyState
          icon="file-text"
          title="No reports yet"
          description="A report recorded against an order will be listed here."
        />
      ) : (
        <ul className="space-y-3">
          {reports.data.data.map((report) => (
            <li
              key={report.id}
              className="rounded-md border border-border bg-card p-4"
            >
              <div className="flex flex-wrap items-baseline justify-between gap-2">
                <p className="text-sm font-semibold">
                  {report.title ?? "Report"}
                </p>
                <p className="text-xs text-muted-foreground">
                  {statusWord(report.reportStatus ?? report.status)} ·{" "}
                  {when(report.issuedAt ?? report.createdAt)}
                </p>
              </div>
              {report.conclusion === null ||
              report.conclusion === undefined ? null : (
                <p className="mt-1 text-sm">{report.conclusion}</p>
              )}
              <CorrectionPanel
                resource="diagnostic-results"
                entryId={report.id}
                version={report.version}
                queryKey={["provider", "diagnostics"]}
                label="Correct this report"
                fields={[
                  {
                    key: "title",
                    label: "Report title",
                    kind: "text",
                    value: report.title ?? "",
                  },
                  {
                    key: "conclusion",
                    label: "Conclusion",
                    kind: "textarea",
                    value: report.conclusion ?? "",
                  },
                  {
                    key: "reportStatus",
                    label: "Final or preliminary",
                    kind: "select",
                    value: report.reportStatus ?? "final",
                    options: ["final", "preliminary"],
                  },
                ]}
              />
            </li>
          ))}
        </ul>
      )}
    </SectionCard>
  )
}
