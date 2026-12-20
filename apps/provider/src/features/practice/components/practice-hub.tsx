"use client"

import { NavList } from "@/components/layout/nav-list"
import { useParams } from "next/navigation"

const LINKS = [
  {
    label: "Profile",
    description: "Your public professional profile",
    href: "/practice/profile",
    icon: "user",
  },
  {
    label: "Schedule",
    description: "Weekly hours and generated slots",
    href: "/practice/schedule",
    icon: "calendar",
  },
  {
    label: "Credentials",
    description: "Licences and their verification",
    href: "/practice/credentials",
    icon: "shield",
  },
  {
    label: "Specialties",
    description: "Specialties linked to your practice",
    href: "/practice/specialties",
    icon: "stethoscope",
  },
] as const

/** The practice area: every screen inside it, one tile each. */
export function PracticeHub() {
  const params = useParams<{ workspaceId?: string }>()
  const base = `/w/${params?.workspaceId ?? ""}`
  return (
    <NavList
      label={"practice"}
      links={LINKS.map((link) => ({ ...link, href: base + link.href }))}
    />
  )
}
