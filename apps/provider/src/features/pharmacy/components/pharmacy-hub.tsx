"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Catalog",
    description: "Medicines the pharmacy stocks",
    href: "/pharmacy/catalog",
    icon: "shield",
  },
  {
    label: "Dispensing",
    description: "Dispense records for prescriptions",
    href: "/pharmacy/dispensing",
    icon: "check",
  },
  {
    label: "Inventory",
    description: "Stock movements and counts",
    href: "/pharmacy/inventory",
    icon: "building",
  },
  {
    label: "Refills",
    description: "Refill requests awaiting review",
    href: "/pharmacy/refills",
    icon: "clock",
  },
] as const

/** The pharmacy area: every screen inside it, one tile each. */
export function PharmacyHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"pharmacy"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
