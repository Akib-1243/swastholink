"use client"

import { BillingRecordPanel } from "./record-panel"
import type { BillingAction } from "../types/records"

const ACTIONS: readonly BillingAction[] = [
  { label: "Issue", verb: "issue", when: ["draft"] },
  {
    label: "Void",
    verb: "void",
    confirm: "Void this invoice?",
    tone: "destructive",
  },
]

export function BillingInvoiceDetailView() {
  return (
    <BillingRecordPanel
      resource="finance/invoicing"
      singular="invoice"
      statusField="status"
      titleField=""
      detailBase="/billing/invoices"
      actions={ACTIONS}
    />
  )
}
