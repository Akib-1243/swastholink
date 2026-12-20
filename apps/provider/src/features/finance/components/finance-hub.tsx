"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Accounting",
    description: "Accounting periods and their close",
    href: "/finance/accounting",
    icon: "building",
  },
  {
    label: "Claims",
    description: "Insurance and payer claims",
    href: "/finance/claims",
    icon: "shield",
  },
  {
    label: "Compensation",
    description: "Staff and professional compensation",
    href: "/finance/compensation",
    icon: "users",
  },
  {
    label: "Coverage",
    description: "Coverage rules and agreements",
    href: "/finance/coverage",
    icon: "shield",
  },
  {
    label: "Ledgers",
    description: "Posted ledger entries",
    href: "/finance/ledgers",
    icon: "history",
  },
  {
    label: "Payables",
    description: "Amounts owed to suppliers",
    href: "/finance/payables",
    icon: "clock",
  },
  {
    label: "Payments",
    description: "Incoming and outgoing payments",
    href: "/finance/payments",
    icon: "check",
  },
  {
    label: "Receivables",
    description: "Amounts owed by patients and payers",
    href: "/finance/receivables",
    icon: "clock",
  },
  {
    label: "Reconciliation",
    description: "Matching statements to the ledger",
    href: "/finance/reconciliation",
    icon: "monitor",
  },
  {
    label: "Refunds",
    description: "Refund requests and their status",
    href: "/finance/refunds",
    icon: "arrow",
  },
  {
    label: "Settlements",
    description: "Settlement batches and reconciliation",
    href: "/finance/settlements",
    icon: "building",
  },
] as const

/** The finance area: every screen inside it, one tile each. */
export function FinanceHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"finance"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
