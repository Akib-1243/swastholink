"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState } from "react"
import { DetailList } from "@/components/shared/detail-list"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { providerRequests } from "@/lib/api/provider-requests"

const ROOT = "/api/v1/finance"

/* ------------------------------------------------------------------ types */

type Row = Record<string, unknown>

interface ListPage {
  readonly data: readonly Row[]
  readonly meta?: { readonly total: number; readonly page: number }
}

export interface InvoiceItem {
  readonly id: string
  readonly description: string
  readonly quantity: number
  readonly unitPriceMinor: number
  readonly taxMinor: number
  readonly totalMinor: number
}

export interface Invoice {
  readonly id: string
  readonly version: number
  readonly billingAccountId: string
  readonly invoiceNumber: string
  readonly currency: string
  readonly totalMinor: number
  readonly amountPaidMinor: number
  readonly amountDueMinor: number
  readonly status: string
  readonly issuedAt: string | null
  readonly dueAt: string | null
  readonly items: readonly InvoiceItem[]
  readonly createdAt: string | null
}

export interface Payment {
  readonly id: string
  readonly version: number
  readonly invoiceId: string
  readonly patientId: string
  readonly providerReference: string | null
  readonly amountMinor: number
  readonly currency: string
  readonly status: string
  readonly createdAt: string | null
}

/* -------------------------------------------------------------------- api */

export const financeApi = {
  invoices() {
    return providerRequests.get<ListPage>(`${ROOT}/invoicing`, {
      query: { perPage: 50 },
    })
  },
  invoice(id: string) {
    return providerRequests.get<Invoice>(
      `${ROOT}/invoicing/${encodeURIComponent(id)}`
    )
  },
  createInvoice(body: Record<string, unknown>) {
    return providerRequests.request("POST", `${ROOT}/invoicing`, { body })
  },
  issueInvoice(id: string, version: number) {
    return providerRequests.request(
      "POST",
      `${ROOT}/invoicing/${encodeURIComponent(id)}/issue`,
      { body: { version } }
    )
  },
  voidInvoice(id: string, version: number) {
    return providerRequests.request(
      "POST",
      `${ROOT}/invoicing/${encodeURIComponent(id)}/void`,
      { body: { version } }
    )
  },
  payments() {
    return providerRequests.get<ListPage>(`${ROOT}/payments`, {
      query: { perPage: 50 },
    })
  },
  createIntent(body: Record<string, unknown>) {
    return providerRequests.request("POST", `${ROOT}/payments/intents`, {
      body,
    })
  },
  cancelPayment(id: string, version: number) {
    return providerRequests.request(
      "POST",
      `${ROOT}/payments/${encodeURIComponent(id)}/cancel`,
      { body: { version } }
    )
  },
  refunds() {
    return providerRequests.get<ListPage>(`${ROOT}/refunds`, {
      query: { perPage: 50 },
    })
  },
  requestRefund(body: Record<string, unknown>) {
    return providerRequests.request("POST", `${ROOT}/refunds`, { body })
  },
}

/* ------------------------------------------------------------------ hooks */

const KEY = ["provider", "finance"] as const

export function useInvoices() {
  return useQuery({
    queryKey: [...KEY, "invoices"],
    queryFn: financeApi.invoices,
  })
}

export function useInvoice(id: string) {
  return useQuery({
    queryKey: [...KEY, "invoice", id],
    queryFn: () => financeApi.invoice(id),
    enabled: id.length > 0,
  })
}

export function usePayments() {
  return useQuery({
    queryKey: [...KEY, "payments"],
    queryFn: financeApi.payments,
  })
}

export function useRefunds() {
  return useQuery({
    queryKey: [...KEY, "refunds"],
    queryFn: financeApi.refunds,
  })
}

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
    return "Not set"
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

/**
 * Money is stored in minor units. This prints it the way a person reads it:
 * BDT 1,250.00 — never a float sum, only integer division and remainder.
 */
export function money(
  minor: number | null | undefined,
  currency: string | undefined = "BDT"
): string {
  if (minor === null || minor === undefined) {
    return "—"
  }

  const sign = minor < 0 ? "−" : ""
  const absolute = Math.abs(minor)
  const whole = Math.trunc(absolute / 100)
  const paisa = absolute % 100
  const grouped = String(whole).replace(/\B(?=(\d{3})+(?!\d))/g, ",")

  return `${sign}${currency} ${grouped}.${String(paisa).padStart(2, "0")}`
}

/** Taka entered by a person → minor units, without floating point. */
export function toMinor(taka: string): number | null {
  const trimmed = taka.trim()

  if (!/^\d+(\.\d{1,2})?$/.test(trimmed)) {
    return null
  }

  const [whole = "0", paisa = ""] = trimmed.split(".")

  return (
    Number.parseInt(whole, 10) * 100 + Number.parseInt(paisa.padEnd(2, "0"), 10)
  )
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
  draft: "Draft",
  issued: "Issued",
  partially_paid: "Partly paid",
  paid: "Paid",
  voided: "Voided",
  overdue: "Overdue",
  pending: "Pending",
  processing: "Processing",
  succeeded: "Succeeded",
  failed: "Failed",
  cancelled: "Cancelled",
  requested: "Requested",
  approved: "Approved",
  declined: "Declined",
}

export function invoiceStatusWord(status: string | undefined = ""): string {
  return statusWords[status] ?? status.replaceAll("_", " ")
}

function Badge({ value }: { readonly value: string }) {
  return (
    <span className="rounded-full border border-border px-2 py-0.5 text-xs">
      {invoiceStatusWord(value)}
    </span>
  )
}

/* --------------------------------------------------------------- invoices */

export function InvoiceBoard() {
  const invoices = useInvoices()
  const refresh = useRefresh()
  const [creating, setCreating] = useState(false)
  const [form, setForm] = useState({
    billingAccountId: "",
    invoiceNumber: "",
    currency: "BDT",
    total: "",
    dueAt: "",
    description: "",
    quantity: "1",
    unit: "",
  })
  const [notice, setNotice] = useState<string | null>(null)

  const totalMinor = toMinor(form.total)
  const unitMinor = toMinor(form.unit)
  const quantity = Number.parseInt(form.quantity, 10)

  const create = useMutation({
    mutationFn: () =>
      financeApi.createInvoice({
        billingAccountId: form.billingAccountId,
        invoiceNumber: form.invoiceNumber.trim(),
        currency: form.currency.trim().toUpperCase() || "BDT",
        totalMinor: totalMinor ?? 0,
        issuedAt: new Date().toISOString(),
        ...(form.dueAt.length > 0
          ? { dueAt: new Date(`${form.dueAt}T23:59:59+06:00`).toISOString() }
          : {}),
        ...(form.description.trim().length > 0 && unitMinor !== null
          ? {
              items: [
                {
                  description: form.description.trim(),
                  quantity:
                    Number.isNaN(quantity) || quantity < 1 ? 1 : quantity,
                  unitPriceMinor: unitMinor,
                },
              ],
            }
          : {}),
      }),
    onSuccess: () => {
      setForm({
        billingAccountId: "",
        invoiceNumber: "",
        currency: "BDT",
        total: "",
        dueAt: "",
        description: "",
        quantity: "1",
        unit: "",
      })
      setNotice("Invoice created as issued.")
      refresh()
    },
  })

  const canCreate =
    form.billingAccountId !== "" &&
    form.invoiceNumber.trim() !== "" &&
    totalMinor !== null

  return (
    <div className="space-y-6">
      <SectionCard
        title="Invoices"
        description="Each invoice shows what is owed, what is paid and what is still due."
      >
        {invoices.isPending ? (
          <Loading />
        ) : invoices.isError ? (
          <Failed
            error={invoices.error}
            retry={() => void invoices.refetch()}
          />
        ) : invoices.data.data.length === 0 ? (
          <EmptyState
            icon="file-text"
            title="No invoices"
            description="An invoice raised on a billing account will be listed here."
          />
        ) : (
          <ul className="space-y-3">
            {invoices.data.data.map((row) => {
              const id = text(row, "id")
              const currency = text(row, "currency") || "BDT"
              const total = Number(text(row, "totalMinor") || "0")
              const paid = Number(text(row, "amountPaidMinor") || "0")
              const due = Number(text(row, "amountDueMinor") || "0")

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {text(row, "invoiceNumber") || id}
                    </p>
                    <Badge value={text(row, "status")} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    {money(total, currency)} total · {money(paid, currency)}{" "}
                    paid ·{" "}
                    <span className="font-semibold">
                      {money(due, currency)} due
                    </span>
                  </p>
                  <p className="mt-1 text-xs text-muted-foreground">
                    Issued {when(text(row, "issuedAt"))} · due{" "}
                    {when(text(row, "dueAt"))}
                  </p>
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard
        title="Raise an invoice"
        description="The invoice is created as issued. Items are optional; the total is what the patient owes."
      >
        {creating ? (
          <div className="space-y-3">
            <div className="grid gap-3 sm:grid-cols-2">
              <FormField
                id="inv-account"
                label="Billing account id"
                hint="From the patient's billing account"
                className="sm:col-span-2"
              >
                <Input
                  id="inv-account"
                  value={form.billingAccountId}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      billingAccountId: event.target.value,
                    }))
                  }
                />
              </FormField>

              <FormField id="inv-number" label="Invoice number">
                <Input
                  id="inv-number"
                  value={form.invoiceNumber}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      invoiceNumber: event.target.value,
                    }))
                  }
                  placeholder="e.g. INV-2026-0001"
                />
              </FormField>

              <FormField id="inv-currency" label="Currency">
                <Input
                  id="inv-currency"
                  value={form.currency}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      currency: event.target.value,
                    }))
                  }
                  placeholder="BDT"
                />
              </FormField>

              <FormField
                id="inv-total"
                label="Total (taka)"
                hint="For example 1250.00"
              >
                <Input
                  id="inv-total"
                  value={form.total}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      total: event.target.value,
                    }))
                  }
                  placeholder="1250.00"
                />
              </FormField>

              <FormField id="inv-due" label="Due on (optional)">
                <Input
                  id="inv-due"
                  type="date"
                  value={form.dueAt}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      dueAt: event.target.value,
                    }))
                  }
                />
              </FormField>

              <FormField
                id="inv-item"
                label="First item (optional)"
                className="sm:col-span-2"
              >
                <Input
                  id="inv-item"
                  value={form.description}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      description: event.target.value,
                    }))
                  }
                  placeholder="e.g. Consultation, general"
                />
              </FormField>

              <FormField id="inv-qty" label="Quantity">
                <Input
                  id="inv-qty"
                  type="number"
                  min={1}
                  value={form.quantity}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      quantity: event.target.value,
                    }))
                  }
                />
              </FormField>

              <FormField id="inv-unit" label="Unit price (taka)">
                <Input
                  id="inv-unit"
                  value={form.unit}
                  disabled={create.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      unit: event.target.value,
                    }))
                  }
                  placeholder="1250.00"
                />
              </FormField>
            </div>

            <Notice error={create.error} notice={notice} />

            <div className="flex flex-wrap gap-2">
              <Button
                disabled={create.isPending || !canCreate}
                onClick={() => create.mutate()}
              >
                {create.isPending ? "Raising…" : "Raise invoice"}
              </Button>
              <Button variant="outline" onClick={() => setCreating(false)}>
                Close
              </Button>
            </div>

            {totalMinor === null ? (
              <p className="text-xs text-muted-foreground">
                Write the total as taka, up to two decimal places.
              </p>
            ) : null}
            <p className="text-xs text-muted-foreground">
              The server accepts an invoice only for a billing account the
              signed-in account already owns; otherwise it answers 404 rather
              than naming the account.
            </p>
          </div>
        ) : (
          <Button variant="outline" onClick={() => setCreating(true)}>
            Raise an invoice
          </Button>
        )}
      </SectionCard>
    </div>
  )
}

/** One invoice: its items, and the two actions the server allows. */
export function InvoiceDetail({ invoiceId }: { readonly invoiceId: string }) {
  const invoice = useInvoice(invoiceId)
  const refresh = useRefresh()
  const [confirming, setConfirming] = useState<"issue" | "void" | null>(null)
  const [notice, setNotice] = useState<string | null>(null)

  const issue = useMutation({
    mutationFn: (version: number) =>
      financeApi.issueInvoice(invoiceId, version),
    onSuccess: () => {
      setNotice("Invoice issued. The patient now owes it.")
      setConfirming(null)
      refresh()
      void invoice.refetch()
    },
  })

  const voidIt = useMutation({
    mutationFn: (version: number) => financeApi.voidInvoice(invoiceId, version),
    onSuccess: () => {
      setNotice("Invoice voided.")
      setConfirming(null)
      refresh()
      void invoice.refetch()
    },
  })

  if (invoice.isPending) {
    return (
      <SectionCard title="Invoice">
        <Loading />
      </SectionCard>
    )
  }

  if (invoice.isError) {
    return (
      <SectionCard title="Invoice">
        <Failed error={invoice.error} retry={() => void invoice.refetch()} />
      </SectionCard>
    )
  }

  const data = invoice.data
  const closed = data.status === "voided"

  return (
    <div className="space-y-6">
      <SectionCard title={`Invoice ${data.invoiceNumber}`}>
        <DetailList
          items={[
            { label: "Status", value: invoiceStatusWord(data.status) },
            { label: "Total", value: money(data.totalMinor, data.currency) },
            {
              label: "Paid",
              value: money(data.amountPaidMinor, data.currency),
            },
            {
              label: "Still due",
              value: money(data.amountDueMinor, data.currency),
            },
            { label: "Issued", value: when(data.issuedAt) },
            { label: "Due", value: when(data.dueAt) },
            { label: "Record version", value: String(data.version) },
          ]}
        />

        <Notice error={issue.error ?? voidIt.error} notice={notice} />

        {closed ? (
          <p className="text-sm text-muted-foreground">
            This invoice is voided. Raise a new one instead of changing it.
          </p>
        ) : (
          <div className="flex flex-wrap gap-2">
            {data.status === "draft" ? (
              confirming === "issue" ? (
                <>
                  <Button
                    disabled={issue.isPending}
                    onClick={() => issue.mutate(data.version)}
                  >
                    {issue.isPending ? "Issuing…" : "Confirm issue"}
                  </Button>
                  <Button variant="outline" onClick={() => setConfirming(null)}>
                    Cancel
                  </Button>
                </>
              ) : (
                <Button onClick={() => setConfirming("issue")}>
                  Issue invoice
                </Button>
              )
            ) : null}

            {data.status === "draft" || data.status === "issued" ? (
              confirming === "void" ? (
                <>
                  <Button
                    disabled={voidIt.isPending}
                    onClick={() => voidIt.mutate(data.version)}
                  >
                    {voidIt.isPending ? "Voiding…" : "Confirm void"}
                  </Button>
                  <Button variant="outline" onClick={() => setConfirming(null)}>
                    Keep it
                  </Button>
                </>
              ) : (
                <Button variant="outline" onClick={() => setConfirming("void")}>
                  Void invoice
                </Button>
              )
            ) : null}
          </div>
        )}

        <p className="text-xs text-muted-foreground">
          Only a draft can be issued. An invoice with any payment recorded
          cannot be voided — the server answers 409 and asks for a refund
          instead.
        </p>
      </SectionCard>

      <SectionCard title="Items">
        {data.items.length === 0 ? (
          <EmptyState
            icon="file-text"
            title="No item lines"
            description="This invoice was raised with a total but no item detail."
          />
        ) : (
          <ul className="space-y-3">
            {data.items.map((item) => (
              <li
                key={item.id}
                className="rounded-md border border-border bg-card p-4"
              >
                <div className="flex flex-wrap items-baseline justify-between gap-2">
                  <p className="text-sm font-semibold">{item.description}</p>
                  <p className="text-sm">
                    {money(item.totalMinor, data.currency)}
                  </p>
                </div>
                <p className="mt-1 text-xs text-muted-foreground">
                  {item.quantity} × {money(item.unitPriceMinor, data.currency)}
                  {item.taxMinor === 0
                    ? ""
                    : ` · tax ${money(item.taxMinor, data.currency)}`}
                </p>
              </li>
            ))}
          </ul>
        )}
      </SectionCard>
    </div>
  )
}

/* --------------------------------------------------------------- payments */

export function PaymentBoard() {
  const payments = usePayments()
  const invoices = useInvoices()
  const refresh = useRefresh()
  const [notice, setNotice] = useState<string | null>(null)
  const [creating, setCreating] = useState(false)
  const [form, setForm] = useState({
    invoiceId: "",
    amount: "",
    currency: "BDT",
    reference: "",
  })

  const amountMinor = toMinor(form.amount)

  const intent = useMutation({
    mutationFn: () =>
      financeApi.createIntent({
        invoiceId: form.invoiceId,
        amountMinor: amountMinor ?? 0,
        currency: form.currency.trim().toUpperCase() || "BDT",
        ...(form.reference.trim().length > 0
          ? { providerReference: form.reference.trim() }
          : {}),
        idempotencyKey: `web-${form.invoiceId}-${amountMinor ?? 0}-${Date.now()}`,
      }),
    onSuccess: () => {
      setForm({ invoiceId: "", amount: "", currency: "BDT", reference: "" })
      setNotice(
        "Payment intent created. It stays pending until the gateway confirms it."
      )
      refresh()
    },
  })

  const cancel = useMutation({
    mutationFn: (input: { id: string; version: number }) =>
      financeApi.cancelPayment(input.id, input.version),
    onSuccess: () => {
      setNotice("Payment cancelled.")
      refresh()
    },
  })

  return (
    <div className="space-y-6">
      <SectionCard
        title="Payments"
        description="A payment is created as an intent and only becomes succeeded when the gateway says so."
      >
        <Notice error={cancel.error} notice={notice} />

        {payments.isPending ? (
          <Loading />
        ) : payments.isError ? (
          <Failed
            error={payments.error}
            retry={() => void payments.refetch()}
          />
        ) : payments.data.data.length === 0 ? (
          <EmptyState
            icon="file-text"
            title="No payments"
            description="A payment started against an invoice will be listed here."
          />
        ) : (
          <ul className="space-y-3">
            {payments.data.data.map((row) => {
              const id = text(row, "id")
              const version = Number(text(row, "version") || "1")
              const status = text(row, "status")
              const currency = text(row, "currency") || "BDT"

              return (
                <li
                  key={id}
                  className="rounded-md border border-border bg-card p-4"
                >
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <p className="text-sm font-semibold">
                      {money(Number(text(row, "amountMinor") || "0"), currency)}
                    </p>
                    <Badge value={status} />
                  </div>
                  <p className="mt-1 text-xs text-muted-foreground">
                    Invoice {text(row, "invoiceId") || "—"} ·{" "}
                    {when(text(row, "createdAt"))}
                    {text(row, "providerReference").length > 0
                      ? ` · ${text(row, "providerReference")}`
                      : ""}
                  </p>

                  {status === "pending" || status === "processing" ? (
                    <div className="mt-2">
                      <Button
                        variant="outline"
                        disabled={cancel.isPending}
                        onClick={() => cancel.mutate({ id, version })}
                      >
                        Cancel payment
                      </Button>
                    </div>
                  ) : null}
                </li>
              )
            })}
          </ul>
        )}
      </SectionCard>

      <SectionCard
        title="Start a payment"
        description="Creates an intent for an invoice. No card data is handled here."
      >
        {creating ? (
          <div className="space-y-3">
            <div className="grid gap-3 sm:grid-cols-2">
              <FormField
                id="pay-invoice"
                label="Invoice"
                className="sm:col-span-2"
              >
                <NativeSelect
                  id="pay-invoice"
                  value={form.invoiceId}
                  disabled={intent.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      invoiceId: event.target.value,
                    }))
                  }
                >
                  <NativeSelectOption value="">
                    Choose an invoice…
                  </NativeSelectOption>
                  {(invoices.data?.data ?? [])
                    .filter((row) => text(row, "status") !== "voided")
                    .map((row) => (
                      <NativeSelectOption
                        key={text(row, "id")}
                        value={text(row, "id")}
                      >
                        {text(row, "invoiceNumber")} ·{" "}
                        {money(
                          Number(text(row, "amountDueMinor") || "0"),
                          text(row, "currency") || "BDT"
                        )}{" "}
                        due
                      </NativeSelectOption>
                    ))}
                </NativeSelect>
              </FormField>

              <FormField id="pay-amount" label="Amount (taka)">
                <Input
                  id="pay-amount"
                  value={form.amount}
                  disabled={intent.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      amount: event.target.value,
                    }))
                  }
                  placeholder="1250.00"
                />
              </FormField>

              <FormField id="pay-currency" label="Currency">
                <Input
                  id="pay-currency"
                  value={form.currency}
                  disabled={intent.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      currency: event.target.value,
                    }))
                  }
                />
              </FormField>

              <FormField
                id="pay-ref"
                label="Gateway reference (optional)"
                className="sm:col-span-2"
              >
                <Input
                  id="pay-ref"
                  value={form.reference}
                  disabled={intent.isPending}
                  onChange={(event) =>
                    setForm((current) => ({
                      ...current,
                      reference: event.target.value,
                    }))
                  }
                />
              </FormField>
            </div>

            <Notice error={intent.error} notice={null} />

            <div className="flex flex-wrap gap-2">
              <Button
                disabled={
                  intent.isPending ||
                  form.invoiceId === "" ||
                  amountMinor === null ||
                  amountMinor < 1
                }
                onClick={() => intent.mutate()}
              >
                {intent.isPending ? "Starting…" : "Start payment"}
              </Button>
              <Button variant="outline" onClick={() => setCreating(false)}>
                Close
              </Button>
            </div>
            <p className="text-xs text-muted-foreground">
              The amount must be at least one taka. A payment stays pending
              until a signed gateway callback marks it succeeded — nothing here
              can fake that.
            </p>
          </div>
        ) : (
          <Button variant="outline" onClick={() => setCreating(true)}>
            Start a payment
          </Button>
        )}
      </SectionCard>
    </div>
  )
}

/* ---------------------------------------------------------------- refunds */

/**
 * Asks for a refund against a payment.
 *
 * The server wants `paymentId`, `currency`, `amountMinor`, `reasonCode` and an
 * idempotency key — not the free-text amount and reason the old board sent, which
 * the request rejects.
 */
export function RefundRequestForm() {
  const payments = usePayments()
  const refresh = useRefresh()
  const [form, setForm] = useState({
    paymentId: "",
    amount: "",
    currency: "BDT",
    reasonCode: "",
  })
  const [notice, setNotice] = useState<string | null>(null)

  const amountMinor = toMinor(form.amount)
  const chosen = (payments.data?.data ?? []).find(
    (row) => text(row, "id") === form.paymentId
  )

  const request = useMutation({
    mutationFn: () =>
      financeApi.requestRefund({
        paymentId: form.paymentId,
        currency: form.currency.trim().toUpperCase() || "BDT",
        amountMinor: amountMinor ?? 0,
        reasonCode: form.reasonCode.trim(),
        idempotencyKey: `refund-${form.paymentId}-${amountMinor ?? 0}-${Date.now()}`,
      }),
    onSuccess: () => {
      setForm({ paymentId: "", amount: "", currency: "BDT", reasonCode: "" })
      setNotice(
        "Refund requested. It is approved, then completed — completing it is what pays the money back."
      )
      refresh()
    },
  })

  const over = (() => {
    if (chosen === undefined || amountMinor === null) {
      return false
    }

    return amountMinor > Number(text(chosen, "amountMinor") || "0")
  })()

  return (
    <SectionCard
      title="Request a refund"
      description="Against a payment that succeeded. The amount cannot exceed what was paid."
    >
      <div className="grid gap-3 sm:grid-cols-2">
        <FormField id="rf-payment" label="Payment" className="sm:col-span-2">
          <NativeSelect
            id="rf-payment"
            value={form.paymentId}
            disabled={request.isPending}
            onChange={(event) => {
              const id = event.target.value
              const row = (payments.data?.data ?? []).find(
                (item) => text(item, "id") === id
              )
              setForm((current) => ({
                ...current,
                paymentId: id,
                currency: text(row ?? {}, "currency") || current.currency,
                amount:
                  row === undefined
                    ? current.amount
                    : (Number(text(row, "amountMinor") || "0") / 100).toFixed(
                        2
                      ),
              }))
            }}
          >
            <NativeSelectOption value="">Choose a payment…</NativeSelectOption>
            {(payments.data?.data ?? []).map((row) => (
              <NativeSelectOption key={text(row, "id")} value={text(row, "id")}>
                {money(
                  Number(text(row, "amountMinor") || "0"),
                  text(row, "currency") || "BDT"
                )}{" "}
                · {invoiceStatusWord(text(row, "status"))} ·{" "}
                {when(text(row, "createdAt"))}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField id="rf-amount" label="Amount (taka)">
          <Input
            id="rf-amount"
            value={form.amount}
            disabled={request.isPending}
            onChange={(event) =>
              setForm((current) => ({ ...current, amount: event.target.value }))
            }
          />
        </FormField>

        <FormField id="rf-currency" label="Currency">
          <Input
            id="rf-currency"
            value={form.currency}
            disabled={request.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                currency: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField
          id="rf-reason"
          label="Reason code"
          hint="A short code the finance team reads, e.g. duplicate_charge"
          className="sm:col-span-2"
        >
          <Input
            id="rf-reason"
            value={form.reasonCode}
            disabled={request.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                reasonCode: event.target.value,
              }))
            }
          />
        </FormField>
      </div>

      <Notice error={request.error} notice={notice} />
      {over ? (
        <p className="text-xs text-destructive">
          That is more than the payment was for. The gateway would refuse it.
        </p>
      ) : null}

      <Button
        disabled={
          request.isPending ||
          form.paymentId === "" ||
          amountMinor === null ||
          amountMinor < 1 ||
          form.reasonCode.trim() === "" ||
          over
        }
        onClick={() => request.mutate()}
      >
        {request.isPending ? "Requesting…" : "Request refund"}
      </Button>
    </SectionCard>
  )
}
