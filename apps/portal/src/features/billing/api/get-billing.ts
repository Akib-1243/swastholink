import "server-only"
import type {
  BillingAccount,
  Invoice,
  OffsetPage,
  Payment,
  Receivable,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { INVOICES_PER_PAGE } from "../utils/billing-display"

export type BillingAccountsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<BillingAccount> }
  | { readonly status: "error" }

export type InvoicesResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Invoice> }
  | { readonly status: "error" }

export type InvoiceResult =
  | { readonly status: "ok"; readonly result: Invoice }
  | { readonly status: "error" }

export type PaymentsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Payment> }
  | { readonly status: "error" }

export type ReceivablesResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Receivable> }
  | { readonly status: "error" }

/** The signed-in patient's own billing accounts. */
export async function getBillingAccounts(params: {
  page: number
}): Promise<BillingAccountsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.finance.listBillingAccounts<
      OffsetPage<BillingAccount>
    >({
      page: params.page,
      perPage: INVOICES_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** The signed-in patient's own invoices. */
export async function getInvoices(params: {
  page: number
}): Promise<InvoicesResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.finance.listInvoices<OffsetPage<Invoice>>({
      page: params.page,
      perPage: INVOICES_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** One invoice of the signed-in patient. */
export async function getInvoice(id: string): Promise<InvoiceResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.finance.getInvoice<Invoice>(id)
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** The payments the signed-in patient made. */
export async function getPayments(params: {
  page: number
}): Promise<PaymentsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.finance.listPayments<OffsetPage<Payment>>({
      page: params.page,
      perPage: INVOICES_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/**
 * The money the signed-in patient owes. The server derives it from the
 * invoices and their payments, so a receivable can never disagree with the
 * invoice it comes from.
 */
export async function getReceivables(params: {
  page: number
}): Promise<ReceivablesResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.finance.listReceivables<OffsetPage<Receivable>>(
      {
        page: params.page,
        perPage: INVOICES_PER_PAGE,
      }
    )
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
