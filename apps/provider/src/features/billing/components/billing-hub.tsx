"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Charges",
    description: "Line charges raised on patient accounts",
    href: "/billing/charges",
    icon: "check",
  },
  {
    label: "Estimates",
    description: "Cost estimates shared before care",
    href: "/billing/estimates",
    icon: "clock",
  },
  {
    label: "Invoices",
    description: "Issued invoices and their settlement",
    href: "/billing/invoices",
    icon: "building",
  },
  {
    label: "Pricing",
    description: "Service prices for this workspace",
    href: "/billing/pricing",
    icon: "shield",
  },
] as const

/** The billing area: every screen inside it, one tile each. */
export function BillingHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"billing"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
