"use client"

import * as React from "react"
import { ArrowLeftIcon } from "lucide-react"
import { cn } from "cn"
import { iconButtonVisualVariants } from "@swastholink/ui/components/icon-button"

export type RouteBreadcrumbLinkElement = React.ElementType<{
  href: string
  className?: string
  "aria-label"?: string
  title?: string
  children?: React.ReactNode
}>

interface RouteBackContextValue {
  readonly href: string
  readonly label: string
  readonly LinkComponent: RouteBreadcrumbLinkElement
}

const RouteBackContext = React.createContext<RouteBackContextValue | null>(null)

const UUID_OR_ID_PATTERN =
  /^(?:[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}|[0-9a-f]{20,}|[0-9]+)$/i

function formatSegment(segment: string): string {
  let decoded: string
  try {
    decoded = decodeURIComponent(segment)
  } catch {
    decoded = segment
  }
  if (UUID_OR_ID_PATTERN.test(decoded)) {
    return "Details"
  }
  const words = decoded.replace(/[-_]+/g, " ").trim()
  if (!words) {
    return "Details"
  }
  return words.charAt(0).toUpperCase() + words.slice(1)
}

function normalizePath(path: string): string {
  const trimmed = path.replace(/\/+$/, "")
  return trimmed || "/"
}

function resolveParent({
  pathname,
  basePath = "",
  labels = {},
  parentMap = {},
}: {
  readonly pathname: string
  readonly basePath?: string
  readonly labels?: Readonly<Record<string, string>>
  readonly parentMap?: Readonly<Record<string, string>>
}): { readonly href: string; readonly label: string } | null {
  const normalizedBase = basePath ? normalizePath(basePath) : ""
  const normalizedPath = normalizePath(pathname)

  const relativePath =
    normalizedBase && normalizedPath.startsWith(normalizedBase)
      ? normalizedPath.slice(normalizedBase.length) || "/"
      : normalizedPath

  const segments = relativePath.split("/").filter(Boolean)
  if (segments.length === 0) {
    return null
  }

  const trail: { href: string; label: string }[] = []

  if (segments.length === 1) {
    const fullHref = `${normalizedBase}/${segments[0]}`
    const parentHref = parentMap[fullHref]
    if (!parentHref) {
      return null
    }
    trail.push({
      href: parentHref,
      label:
        labels[parentHref] ??
        formatSegment(parentHref.split("/").filter(Boolean).pop() ?? ""),
    })
    trail.push({
      href: fullHref,
      label: labels[fullHref] ?? formatSegment(segments[0] ?? ""),
    })
  } else {
    let acc = normalizedBase
    for (const seg of segments) {
      acc += `/${seg}`
      trail.push({
        href: acc,
        label: labels[acc] ?? formatSegment(seg),
      })
    }
  }

  return trail[trail.length - 2] ?? null
}

function BackIconLink({
  href,
  label,
  ariaLabel: customAriaLabel,
  LinkComponent = "a",
  className,
}: {
  readonly href: string
  readonly label: string
  readonly ariaLabel?: string
  readonly LinkComponent?: RouteBreadcrumbLinkElement
  readonly className?: string
}) {
  const ariaLabel = customAriaLabel ?? `Back to ${label}`

  return (
    <LinkComponent
      href={href}
      aria-label={ariaLabel}
      title={ariaLabel}
      className={cn(
        "group/back inline-flex size-11 shrink-0 items-center justify-center rounded-full outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring focus-visible:outline-solid",
        className
      )}
    >
      <span
        className={cn(
          iconButtonVisualVariants({ variant: "standard" }),
          "group-hover/back:bg-primary/10 group-hover/back:text-primary"
        )}
      >
        <ArrowLeftIcon aria-hidden="true" />
      </span>
    </LinkComponent>
  )
}

/**
 * Provides the computed parent route to `PageHeader` (`AutoBackButton`) for
 * all nested pages inside a shell.
 */
function RouteBackProvider({
  pathname,
  basePath = "",
  labels = {},
  parentMap = {},
  LinkComponent = "a",
  children,
}: {
  readonly pathname: string
  readonly basePath?: string
  readonly labels?: Readonly<Record<string, string>>
  readonly parentMap?: Readonly<Record<string, string>>
  readonly LinkComponent?: RouteBreadcrumbLinkElement
  readonly children: React.ReactNode
}) {
  const parent = React.useMemo(
    () => resolveParent({ pathname, basePath, labels, parentMap }),
    [pathname, basePath, labels, parentMap]
  )

  const value = React.useMemo<RouteBackContextValue | null>(
    () => (parent ? { ...parent, LinkComponent } : null),
    [parent, LinkComponent]
  )

  return (
    <RouteBackContext.Provider value={value}>
      {children}
    </RouteBackContext.Provider>
  )
}

/**
 * Renders the inline M3 back icon button when inside a `RouteBackProvider` on
 * a nested route.
 */
function AutoBackButton({ className }: { readonly className?: string }) {
  const ctx = React.useContext(RouteBackContext)
  if (!ctx) {
    return null
  }

  return (
    <BackIconLink
      href={ctx.href}
      label={ctx.label}
      LinkComponent={ctx.LinkComponent}
      className={className}
    />
  )
}

/**
 * Standalone automatic back icon button derived from `pathname`.
 * Returns `null` on top-level (1-segment) pages.
 */
function RouteBreadcrumb({
  pathname,
  basePath = "",
  labels = {},
  parentMap = {},
  LinkComponent = "a",
  className,
}: {
  readonly pathname: string
  readonly basePath?: string
  readonly labels?: Readonly<Record<string, string>>
  readonly parentMap?: Readonly<Record<string, string>>
  readonly LinkComponent?: RouteBreadcrumbLinkElement
  readonly className?: string
}) {
  const parent = resolveParent({ pathname, basePath, labels, parentMap })
  if (!parent) {
    return null
  }

  return (
    <div className={cn(className)}>
      <BackIconLink
        href={parent.href}
        label={parent.label}
        LinkComponent={LinkComponent}
      />
    </div>
  )
}

export {
  BackIconLink,
  RouteBreadcrumb,
  RouteBreadcrumb as RouteBackButton,
  RouteBackProvider,
  AutoBackButton,
}
