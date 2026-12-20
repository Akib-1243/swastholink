import { hasCapability } from "./has-capability"

/** A menu entry that may name the capability it needs. */
export interface CapabilityGated {
  readonly capability?: string
}

/**
 * Display-only menu filtering (gap G-23).
 *
 * Keeps every entry that names no capability, and an entry that names one only when it is granted.
 * Fails closed: an entry with a capability is hidden unless the user holds it. The server still
 * decides what a request may read; this only keeps links the user cannot use out of the menu.
 */
export function filterNavigation<T extends CapabilityGated>(
  items: readonly T[],
  granted: readonly string[]
): T[] {
  return items.filter(
    (item) =>
      item.capability === undefined || hasCapability(granted, item.capability)
  )
}

/**
 * Filters several named menu groups at once, keeping the group names and order.
 */
export function filterNavigationGroups<T extends CapabilityGated>(
  groups: Readonly<Record<string, readonly T[]>>,
  granted: readonly string[]
): Record<string, T[]> {
  const out: Record<string, T[]> = {}
  for (const [name, items] of Object.entries(groups)) {
    out[name] = filterNavigation(items, granted)
  }
  return out
}
