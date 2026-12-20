"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Batches",
    description: "Product batches and their release",
    href: "/supply/batches",
    icon: "building",
  },
  {
    label: "Catalog",
    description: "Products this workspace stocks",
    href: "/supply/catalog",
    icon: "shield",
  },
  {
    label: "Distribution",
    description: "Distribution orders to locations",
    href: "/supply/distribution",
    icon: "arrow",
  },
  {
    label: "Inventory",
    description: "Stock movements and counts",
    href: "/supply/inventory",
    icon: "history",
  },
  {
    label: "Procurement",
    description: "Procurement cases in progress",
    href: "/supply/procurement",
    icon: "clock",
  },
  {
    label: "Purchase orders",
    description: "Orders sent to suppliers",
    href: "/supply/purchase-orders",
    icon: "check",
  },
  {
    label: "Recalls",
    description: "Product recalls and their progress",
    href: "/supply/recalls",
    icon: "bell",
  },
  {
    label: "Receiving",
    description: "Goods received against orders",
    href: "/supply/receiving",
    icon: "check",
  },
  {
    label: "Requisitions",
    description: "Internal requests for stock",
    href: "/supply/requisitions",
    icon: "clock",
  },
  {
    label: "Returns",
    description: "Stock returned to suppliers",
    href: "/supply/returns",
    icon: "arrow",
  },
  {
    label: "Suppliers",
    description: "Approved suppliers and contacts",
    href: "/supply/suppliers",
    icon: "users",
  },
  {
    label: "Transfers",
    description: "Stock moved between stores",
    href: "/supply/transfers",
    icon: "arrow",
  },
  {
    label: "Warehouses",
    description: "Stores and warehouses",
    href: "/supply/warehouses",
    icon: "building",
  },
] as const

/** The supply chain area: every screen inside it, one tile each. */
export function SupplyHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"supply chain"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
