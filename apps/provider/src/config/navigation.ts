import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"

import { routes } from "./routes"

export type NavigationItem = HrefNavigationItem

export interface WorkspaceNavigation {
  readonly main: readonly NavigationItem[]
  readonly organization: readonly NavigationItem[]
}

/**
 * Builds the navigation groups for a given workspace.
 *
 * Provider routes are scoped to a workspace, so the navigation is derived
 * from the active `workspaceId` rather than declared statically.
 */
export function buildWorkspaceNavigation(
  workspaceId: string
): WorkspaceNavigation {
  const scope = `/w/${encodeURIComponent(workspaceId)}`

  return {
    main: [
      {
        title: "Dashboard",
        href: `${scope}/dashboard`,
        icon: "layout-dashboard",
      },
      {
        title: "Appointments",
        href: routes.workspaceScoped.appointments.index(workspaceId),
        icon: "calendar",
      },
      {
        title: "Patients",
        href: routes.workspaceScoped.patients.index(workspaceId),
        icon: "users",
      },
      {
        title: "Clinical",
        href: routes.workspaceScoped.clinical.index(workspaceId),
        icon: "stethoscope",
      },
      {
        title: "Prescriptions",
        href: `${scope}/prescriptions`,
        icon: "clipboard-list",
      },
      {
        title: "Diagnostics",
        href: routes.workspaceScoped.diagnostics.index(workspaceId),
        icon: "test-tube",
      },
      {
        title: "Documents",
        href: `${scope}/documents`,
        icon: "file-text",
      },
      {
        title: "Integrations",
        href: `${scope}/integrations`,
        icon: "plug",
      },
      {
        title: "Intelligence",
        href: `${scope}/intelligence`,
        icon: "sparkles",
      },
      {
        title: "Analytics",
        href: `${scope}/analytics`,
        icon: "chart",
      },
    ],

    organization: [
      {
        title: "Workspace",
        href: `${scope}/workspace/profile`,
        section: `${scope}/workspace`,
        icon: "building",
      },
      {
        title: "Locations",
        href: `${scope}/workspace/locations`,
        icon: "building",
      },
      {
        title: "Members",
        href: `${scope}/workspace/members`,
        icon: "users",
      },
      {
        title: "Practice",
        href: `${scope}/practice/profile`,
        section: `${scope}/practice`,
        icon: "stethoscope",
      },
      {
        title: "Settings",
        href: `${scope}/settings`,
        icon: "settings",
      },
    ],
  }
}
