import { filterNavigation } from "@swastholink/permissions"
import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { navigation } from "./navigation"

export type NavigationGroup = keyof typeof navigation

/** The admin navigation a user's platform capabilities allow (gap G-23). */
export type AdminNavigation = Readonly<
  Record<NavigationGroup, readonly HrefNavigationItem[]>
>

/**
 * The capability a group's entries need when no entry-level rule names one (gap G-23).
 * These are the platform capabilities the role seeder grants. `undefined` means every
 * holder of `admin.enter` may see the group.
 */
const GROUP_CAPABILITY: Readonly<Record<NavigationGroup, string | undefined>> =
  {
    main: undefined,
    organizations: "verification.read.scoped",
    professionals: "verification.read.scoped",
    providers: "verification.read.scoped",
    governance: "catalog.manage",
    operations: "operations.read",
    finance: "operations.read",
    content: "catalog.manage",
    integrations: "operations.read",
    platform: "admin.enter",
    support: "support.manage",
    security: "admin.enter",
  }

/**
 * Entries whose capability differs from their group's. `null` removes the group
 * requirement: the entry is shown to every admin.
 */
const ITEM_CAPABILITY: Readonly<
  Partial<Record<NavigationGroup, Readonly<Record<string, string | null>>>>
> = {
  main: {
    Analytics: "operations.read",
    Reports: "operations.read",
    Dashboard: null,
    Notifications: null,
  },
  providers: {
    "Listing review": "verification.review",
  },
  platform: {
    Intelligence: "ai.manage",
    Privacy: "retention.manage",
    Settings: "catalog.manage",
  },
  security: {
    Users: "account.manage",
    Identities: "account.read",
    Participation: "account.read",
    "Admin Users": "account.read",
    "User Verification": "verification.read.scoped",
    Roles: "role.manage",
    Permissions: "role.manage",
    "Audit Logs": "audit.read.scoped",
    "Login Activity": "audit.read.scoped",
    "Data Access": "audit.read.scoped",
    Compliance: "audit.read.scoped",
  },
}

/** The capability one menu entry needs; `undefined` when everyone admitted may see it. */
export function capabilityOf(
  group: NavigationGroup,
  title: string
): string | undefined {
  const overrides = ITEM_CAPABILITY[group]
  if (
    overrides !== undefined &&
    Object.prototype.hasOwnProperty.call(overrides, title)
  ) {
    const value = overrides[title]
    return value === null ? undefined : value
  }
  return GROUP_CAPABILITY[group]
}

/**
 * The admin navigation allowed for these platform capabilities (gap G-23).
 * Display only: the API still decides what each request may read. An entry that names a
 * capability is left out when it is not granted; an entry without one is always shown.
 */
export function adminNavigationFor(
  granted: readonly string[]
): AdminNavigation {
  const out = {} as Record<NavigationGroup, readonly HrefNavigationItem[]>
  for (const group of Object.keys(navigation) as NavigationGroup[]) {
    const items = (navigation[group] as readonly HrefNavigationItem[]).map(
      (item) => ({ ...item, capability: capabilityOf(group, item.title) })
    )
    out[group] = filterNavigation(items, granted)
  }
  return out
}
