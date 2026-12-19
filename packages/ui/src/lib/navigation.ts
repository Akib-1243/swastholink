import type { IconName } from "../icons"

export interface NavigationItem {
  id: string
  label: string
  route: string
  icon: IconName
  match?: "exact" | "prefix"
  /** Extra search words matched by command palettes. */
  readonly keywords?: readonly string[]
}

export interface HrefNavigationItem {
  readonly title: string
  readonly href: string
  /** The path that makes the item active, when it is not `href`. */
  readonly section?: string
  readonly icon?: IconName
  readonly match?: "exact" | "prefix"
  /** Extra search words matched by command palettes. */
  readonly keywords?: readonly string[]
}

export interface NavigationGroup {
  id: string
  label: string
  items: NavigationItem[]
}
export type NavigationDestination = {
  id: string
  label: string
  description?: string
  href: string
  icon: IconName
  current?: boolean
}

export function isHrefNavigationActive(
  pathname: string,
  href: string,
  match: "exact" | "prefix" = "prefix"
): boolean {
  return (
    pathname === href || (match === "prefix" && pathname.startsWith(`${href}/`))
  )
}

export function findActiveHrefNavigationItem<T extends HrefNavigationItem>(
  pathname: string,
  items: readonly T[]
): T | undefined {
  const scope = (item: T) => item.section ?? item.href
  return items
    .filter((item) => isHrefNavigationActive(pathname, scope(item), item.match))
    .sort((a, b) => scope(b).length - scope(a).length)[0]
}

export function activeNavigation(path: string, items: NavigationItem[]) {
  return items
    .filter(
      (i) =>
        path === i.route ||
        (i.match === "prefix" && path.startsWith(i.route + "/"))
    )
    .sort((a, b) => b.route.length - a.route.length)[0]
}

export function buildRoute<P extends string>(
  pattern: P,
  params: Readonly<Record<string, string>>
): string {
  return pattern.replace(/\[([^\]]+)\]/g, (_, key: string) => {
    const value = params[key]
    const containsControlCharacter = [...(value ?? "")].some((character) => {
      const codePoint = character.codePointAt(0)!
      return codePoint <= 0x1f || codePoint === 0x7f
    })
    if (
      !value ||
      value === "." ||
      value === ".." ||
      /[\\/%?#]/.test(value) ||
      containsControlCharacter
    )
      throw new Error(`Invalid route parameter: ${key}`)
    return encodeURIComponent(value)
  })
}

export function activeQuickNavigation(
  path: string,
  items: NavigationItem[],
  scopes: Readonly<Record<string, string>> = {}
) {
  return (
    activeNavigation(path, items) ??
    items.find((item) => {
      const scope = scopes[item.id]
      return scope && (path === scope || path.startsWith(scope + "/"))
    })
  )
}
