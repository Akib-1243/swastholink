"use client"

import { NavList } from "@/components/layout/nav-list"

const links = [
  {
    label: "Configuration",
    description: "Platform settings and their effective values",
    href: "/platform/configuration",
    icon: "server" as const,
  },
  {
    label: "Features",
    description: "Master data that drives platform features",
    href: "/platform/features",
    icon: "shield" as const,
  },
  {
    label: "Maintenance",
    description: "Maintenance windows recorded for the platform",
    href: "/platform/maintenance",
    icon: "clock" as const,
  },
  {
    label: "System health",
    description: "Health and readiness probes",
    href: "/platform/system-health",
    icon: "activity" as const,
  },
  {
    label: "Applications",
    description: "Workspaces using the platform",
    href: "/platform/applications",
    icon: "building" as const,
  },
  {
    label: "Privacy",
    description: "Data subject requests and privacy operations",
    href: "/privacy",
    icon: "lock" as const,
  },
  {
    label: "Participation",
    description: "How accounts take part across the platform",
    href: "/users/participation",
    icon: "users" as const,
  },
  {
    label: "Notifications",
    description: "Messages and alerts for your account",
    href: "/notifications",
    icon: "bell" as const,
  },
]

/** The settings screens of the console as one tile grid. */
export function SettingsView() {
  return <NavList label="Settings" links={links} />
}
