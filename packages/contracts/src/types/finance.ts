/** Where an invoice stands against what has been paid. */
export const invoiceStatuses = [
  "issued",
  "partially_paid",
  "paid",
  "void",
] as const

export type InvoiceStatus = (typeof invoiceStatuses)[number]

/** Where a payment stands. */
export const paymentStatuses = [
  "pending",
  "paid",
  "failed",
  "refunded",
] as const

export type PaymentStatus = (typeof paymentStatuses)[number]

/** The account the charges are made on. */
export interface BillingAccount {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly workspaceId: string | null
  readonly currency: string
  readonly balanceMinor: number
  readonly createdAt: string | null
}

/** One line on an invoice. */
export interface InvoiceItem {
  readonly id: string
  readonly description: string
  readonly quantity: number
  readonly unitPriceMinor: number
  readonly taxMinor: number
  readonly totalMinor: number
}

/** A bill for care the patient received. */
export interface Invoice {
  readonly id: string
  readonly version: number
  readonly billingAccountId: string
  readonly invoiceNumber: string
  readonly currency: string
  readonly totalMinor: number
  readonly amountPaidMinor: number
  readonly amountDueMinor: number
  readonly status: InvoiceStatus
  readonly issuedAt: string | null
  readonly dueAt: string | null
  readonly items: readonly InvoiceItem[]
  readonly createdAt: string | null
}

/** One payment made against an invoice. */
export interface Payment {
  readonly id: string
  readonly version: number
  readonly invoiceId: string
  readonly patientId: string
  readonly providerReference: string | null
  readonly amountMinor: number
  readonly currency: string
  readonly status: PaymentStatus
  readonly createdAt: string | null
}

/**
 * Money owed. A receivable is not stored: it is an issued invoice minus what
 * has been paid against it, so it can never disagree with the invoice.
 */
export interface Receivable {
  readonly id: string
  readonly invoiceId: string
  readonly invoiceNumber: string
  readonly currency: string
  readonly totalMinor: number
  readonly amountPaidMinor: number
  readonly amountDueMinor: number
  readonly status: ReceivableStatus
  readonly issuedAt: string | null
  readonly dueAt: string | null
}

/** Where a receivable stands. A void invoice owes nothing. */
export const receivableStatuses = [
  "outstanding",
  "partially_paid",
  "settled",
  "void",
] as const

export type ReceivableStatus = (typeof receivableStatuses)[number]
