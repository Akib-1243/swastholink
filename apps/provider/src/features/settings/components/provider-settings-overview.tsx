import { NavList } from "@/components/layout/nav-list"

const links = [
  {
    label: "Workspaces",
    description: "Switch workspace or open its settings",
    href: "/workspaces",
    icon: "building" as const,
  },
  {
    label: "Notifications",
    description: "Messages and alerts for your account",
    href: "/notifications",
    icon: "bell" as const,
  },
]

/** Provider-wide settings entry: the workspaces you belong to and your notifications. */
export function ProviderSettingsOverview() {
  return <NavList label="Settings" links={links} />
}
