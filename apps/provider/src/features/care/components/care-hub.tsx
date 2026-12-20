"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Caregivers",
    description: "People caring for enrolled patients",
    href: "/care/caregivers",
    icon: "users",
  },
  {
    label: "Enrollment",
    description: "Patients enrolled in care programs",
    href: "/care/enrollment",
    icon: "user",
  },
  {
    label: "Episodes",
    description: "Care episodes and their lifecycle",
    href: "/care/episodes",
    icon: "history",
  },
  {
    label: "Escalations",
    description: "Raised concerns awaiting resolution",
    href: "/care/escalations",
    icon: "bell",
  },
  {
    label: "Medication support",
    description: "Support with taking medicines",
    href: "/care/medication-support",
    icon: "shield",
  },
  {
    label: "Monitoring",
    description: "Home readings recorded between visits",
    href: "/care/monitoring",
    icon: "monitor",
  },
  {
    label: "Patients",
    description: "Patients receiving care in this workspace",
    href: "/care/patients",
    icon: "users",
  },
  {
    label: "Plans",
    description: "Personalised care plans",
    href: "/care/plans",
    icon: "check",
  },
  {
    label: "Programs",
    description: "Structured care programs on offer",
    href: "/care/programs",
    icon: "calendar",
  },
  {
    label: "Rehabilitation",
    description: "Rehabilitation plans and progress",
    href: "/care/rehabilitation",
    icon: "stethoscope",
  },
  {
    label: "Tasks",
    description: "Care tasks assigned to the team",
    href: "/care/tasks",
    icon: "clock",
  },
  {
    label: "Transitions",
    description: "Hand-offs between care settings",
    href: "/care/transitions",
    icon: "arrow",
  },
  {
    label: "Visits",
    description: "Scheduled and completed care visits",
    href: "/care/visits",
    icon: "calendar",
  },
] as const

/** The care delivery area: every screen inside it, one tile each. */
export function CareHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"care delivery"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
