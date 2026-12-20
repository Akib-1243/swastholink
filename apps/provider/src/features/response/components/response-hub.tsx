"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Active responses",
    description: "Responses in progress right now",
    href: "/response/active-responses",
    icon: "bell",
  },
  {
    label: "Assignments",
    description: "Responders assigned to requests",
    href: "/response/assignments",
    icon: "users",
  },
  {
    label: "Coverage",
    description: "Areas covered by response teams",
    href: "/response/coverage",
    icon: "shield",
  },
  {
    label: "Dispatch",
    description: "Dispatch queue and outcomes",
    href: "/response/dispatch",
    icon: "arrow",
  },
  {
    label: "Fleet",
    description: "Ambulances and their readiness",
    href: "/response/fleet",
    icon: "building",
  },
  {
    label: "Handovers",
    description: "Handovers to receiving facilities",
    href: "/response/handovers",
    icon: "check",
  },
  {
    label: "Incidents",
    description: "Response incidents under review",
    href: "/response/incidents",
    icon: "bell",
  },
  {
    label: "Medical transfers",
    description: "Inter-facility medical transfers",
    href: "/response/medical-transfers",
    icon: "arrow",
  },
  {
    label: "Prehospital",
    description: "Care given before arrival",
    href: "/response/prehospital",
    icon: "stethoscope",
  },
  {
    label: "Readiness",
    description: "Team and equipment readiness checks",
    href: "/response/readiness",
    icon: "check",
  },
  {
    label: "Requests",
    description: "Incoming requests for response",
    href: "/response/requests",
    icon: "clock",
  },
  {
    label: "Responders",
    description: "Responders and their availability",
    href: "/response/responders",
    icon: "users",
  },
  {
    label: "Transportation",
    description: "Patient transport jobs",
    href: "/response/transportation",
    icon: "building",
  },
] as const

/** The medical response area: every screen inside it, one tile each. */
export function ResponseHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"medical response"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
