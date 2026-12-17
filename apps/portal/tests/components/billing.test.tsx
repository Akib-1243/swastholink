import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import {
  InvoiceDetail,
  InvoiceList,
  PaymentList,
  ReceivableList,
} from "@/features/billing"

const api = vi.hoisted(() => ({
  listInvoices: vi.fn(),
  getInvoice: vi.fn(),
  listPayments: vi.fn(),
  listReceivables: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    finance: {
      listInvoices: api.listInvoices,
      getInvoice: api.getInvoice,
      listPayments: api.listPayments,
      listReceivables: api.listReceivables,
    },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function invoice(overrides: Record<string, unknown> = {}) {
  return {
    id: "invoice-1",
    version: 1,
    billingAccountId: "account-1",
    invoiceNumber: "INV-001",
    currency: "BDT",
    totalMinor: 500000,
    amountPaidMinor: 0,
    amountDueMinor: 500000,
    status: "issued",
    issuedAt: "2026-01-10T08:00:00Z",
    dueAt: "2026-01-24T08:00:00Z",
    items: [],
    createdAt: "2026-01-10T08:00:00Z",
    ...overrides,
  }
}

function payment(overrides: Record<string, unknown> = {}) {
  return {
    id: "payment-1",
    version: 1,
    invoiceId: "invoice-1",
    patientId: "patient",
    providerReference: null,
    amountMinor: 200000,
    currency: "BDT",
    status: "paid",
    createdAt: "2026-01-12T08:00:00Z",
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

function receivable(overrides: Record<string, unknown> = {}) {
  return {
    id: "invoice-1",
    invoiceId: "invoice-1",
    invoiceNumber: "INV-001",
    currency: "BDT",
    totalMinor: 500000,
    amountPaidMinor: 0,
    amountDueMinor: 500000,
    status: "outstanding",
    issuedAt: "2026-01-10T08:00:00Z",
    dueAt: "2026-01-24T08:00:00Z",
    ...overrides,
  }
}

const show = async (element: React.ReactElement) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {element}
    </QueryClientProvider>
  )

it("lists the patient's own invoices", async () => {
  api.listInvoices.mockResolvedValue(page([invoice()]))

  await show(await InvoiceList({ page: 1 }))

  expect(api.listInvoices).toHaveBeenCalledWith({ page: 1, perPage: 20 })
  expect(screen.getByText("INV-001")).toBeTruthy()
  expect(screen.getByText("Awaiting payment")).toBeTruthy()
})

it("says there are no invoices yet", async () => {
  api.listInvoices.mockResolvedValue(page([]))

  await show(await InvoiceList({ page: 1 }))

  expect(screen.getByText("No invoices yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.listInvoices.mockResolvedValue(page([]))

  await show(await InvoiceList({ page: 3 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("reports a failed load of the invoices", async () => {
  api.listInvoices.mockRejectedValue(new Error("unavailable"))

  await show(await InvoiceList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your invoices could not be loaded")).toBeTruthy()
})

it("reads one invoice with its items", async () => {
  api.getInvoice.mockResolvedValue(
    invoice({
      items: [
        {
          id: "item-1",
          description: "Consultation",
          quantity: 2,
          unitPriceMinor: 250000,
          taxMinor: 0,
          totalMinor: 500000,
        },
      ],
    })
  )

  await show(await InvoiceDetail({ id: "invoice-1" }))

  expect(api.getInvoice).toHaveBeenCalledWith("invoice-1")
  expect(screen.getByText("Consultation × 2")).toBeTruthy()
  expect(screen.getByText("Outstanding")).toBeTruthy()
})

it("says a paid invoice is fully paid and offers no payment form", async () => {
  api.getInvoice.mockResolvedValue(
    invoice({ amountPaidMinor: 500000, amountDueMinor: 0, status: "paid" })
  )

  await show(await InvoiceDetail({ id: "invoice-1" }))

  expect(screen.getByText("This invoice is fully paid.")).toBeTruthy()
  expect(screen.queryByLabelText("Pay invoice")).toBeNull()
})

it("offers to pay an invoice that still owes money", async () => {
  api.getInvoice.mockResolvedValue(invoice())

  await show(await InvoiceDetail({ id: "invoice-1" }))

  expect(screen.getByLabelText("Pay invoice")).toBeTruthy()
})

it("says an invoice has no items listed", async () => {
  api.getInvoice.mockResolvedValue(invoice())

  await show(await InvoiceDetail({ id: "invoice-1" }))

  expect(screen.getByText("No items listed")).toBeTruthy()
})

it("reports a failed load of one invoice", async () => {
  api.getInvoice.mockRejectedValue(new Error("unavailable"))

  await show(await InvoiceDetail({ id: "invoice-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("This invoice could not be loaded")).toBeTruthy()
})

it("lists the payments the patient made", async () => {
  api.listPayments.mockResolvedValue(page([payment()]))

  await show(await PaymentList({ page: 1 }))

  expect(api.listPayments).toHaveBeenCalledWith({ page: 1, perPage: 20 })
  expect(screen.getByText("Paid")).toBeTruthy()
})

it("says there are no payments yet", async () => {
  api.listPayments.mockResolvedValue(page([]))

  await show(await PaymentList({ page: 1 }))

  expect(screen.getByText("No payments yet")).toBeTruthy()
})

it("reports a failed load of the payments", async () => {
  api.listPayments.mockRejectedValue(new Error("unavailable"))

  await show(await PaymentList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your payments could not be loaded")).toBeTruthy()
})

it("lists the money the patient owes", async () => {
  api.listReceivables.mockResolvedValue(page([receivable()]))

  await show(await ReceivableList({ page: 1 }))

  expect(api.listReceivables).toHaveBeenCalledWith({ page: 1, perPage: 20 })
  expect(screen.getByText("INV-001")).toBeTruthy()
  expect(screen.getByText("Awaiting payment")).toBeTruthy()
})

it("shows how much of a receivable is still owed", async () => {
  api.listReceivables.mockResolvedValue(
    page([receivable({ amountPaidMinor: 200000, amountDueMinor: 300000 })])
  )

  await show(await ReceivableList({ page: 1 }))

  expect(screen.getByText(/3,000\.00/)).toBeTruthy()
  expect(screen.getByText(/5,000\.00/)).toBeTruthy()
})

it("says a paid receivable is settled", async () => {
  api.listReceivables.mockResolvedValue(
    page([
      receivable({
        amountPaidMinor: 500000,
        amountDueMinor: 0,
        status: "settled",
      }),
    ])
  )

  await show(await ReceivableList({ page: 1 }))

  expect(screen.getByText("Paid")).toBeTruthy()
})

it("says there is nothing owed", async () => {
  api.listReceivables.mockResolvedValue(page([]))

  await show(await ReceivableList({ page: 1 }))

  expect(screen.getByText("You owe nothing")).toBeTruthy()
})

it("reports a failed load of the receivables", async () => {
  api.listReceivables.mockRejectedValue(new Error("unavailable"))

  await show(await ReceivableList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your balance could not be loaded")).toBeTruthy()
})
