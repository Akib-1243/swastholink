import { existsSync, readdirSync, statSync } from "node:fs"
import { join, relative } from "node:path"

/** Locates the workspace root by walking up until `apps/` is found. */
export function findRepoRoot(): string {
  let dir = process.cwd()
  for (let i = 0; i < 6; i++) {
    if (existsSync(join(dir, "apps"))) return dir
    dir = join(dir, "..")
  }
  throw new Error("repository root not found")
}

/** Collects every page path the App Router of `appDir` actually serves. */
export function realRoutes(appDir: string): string[] {
  const appRoot = join(appDir, "src", "app")
  const out: string[] = []

  function walk(dir: string) {
    for (const entry of readdirSync(dir)) {
      const full = join(dir, entry)
      if (statSync(full).isDirectory()) {
        if (entry.startsWith("@")) continue
        walk(full)
      } else if (entry === "page.tsx") {
        const rel = relative(appRoot, dir).split(/[\\/]/).join("/")
        const segments = rel
          .split("/")
          .filter((s) => !(s.startsWith("(") && s.endsWith(")")))
        const cleaned = segments.join("/")
        out.push(cleaned === "" ? "/" : "/" + cleaned)
      }
    }
  }

  walk(appRoot)
  return out
}

/**
 * True when a declared path resolves to a real page.
 *
 * A declared path matches when it equals the page, when a page lives beneath
 * it, or when the page's dynamic segments accept the declared values.
 */
export function matches(declared: string, real: string): boolean {
  if (declared === real) return true

  // The page lives beneath the declared path.
  if (real.startsWith(`${declared}/`)) return true

  // Dynamic segments on the page accept any single value.
  const pattern = real
    .split("/")
    .map((segment) =>
      segment.startsWith("[") && segment.endsWith("]")
        ? "[^/]+"
        : segment.replace(/[.*+?^${}()|[\]\\]/g, "\\$&")
    )
    .join("/")

  return new RegExp(`^${pattern}/?$`).test(declared)
}

/**
 * Collects every path declared by a route table, including the static
 * prefix of route builders built from template literals.
 */
export function declaredPaths(node: unknown): string[] {
  const paths: string[] = []

  const flatten = (value: unknown): void => {
    if (typeof value === "string") {
      paths.push(value)
    } else if (typeof value === "function") {
      const match = value.toString().match(/`(\/[^`]*?)\$\{/)
      const prefix = match?.[1]
      if (prefix) paths.push(prefix.replace(/\/$/, ""))
    } else if (value && typeof value === "object") {
      for (const child of Object.values(value)) flatten(child)
    }
  }

  flatten(node)
  return paths
}

/** Collects every `href` declared by a navigation configuration. */
export function navigationHrefs(node: unknown): string[] {
  const hrefs: string[] = []

  const collect = (value: unknown): void => {
    if (Array.isArray(value)) {
      for (const item of value) collect(item)
    } else if (value && typeof value === "object") {
      const href = (value as { href?: unknown }).href
      if (typeof href === "string") hrefs.push(href)
      for (const child of Object.values(value)) collect(child)
    }
  }

  collect(node)
  return hrefs
}
