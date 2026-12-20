import type { ReactNode } from "react"
import { PageBreadcrumb, type Crumb } from "./page-breadcrumb"

/**
 * The top of an inner page: breadcrumb, the one h1, a short lead and optional
 * actions. The home page has its own hero instead.
 */
export function PageIntro({
  title,
  description,
  breadcrumb,
  actions,
  eyebrow,
}: {
  readonly title: string
  readonly description?: string
  /** Crumbs after Home; the title is added as the current page when left out. */
  readonly breadcrumb?: readonly Crumb[]
  readonly actions?: ReactNode
  /** Small line above the title, such as badges. */
  readonly eyebrow?: ReactNode
}) {
  return (
    <header className="space-y-4">
      <PageBreadcrumb items={breadcrumb ?? [{ label: title }]} />
      <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div className="max-w-3xl space-y-2">
          {eyebrow ? (
            <div className="flex flex-wrap items-center gap-2">{eyebrow}</div>
          ) : null}
          <h1 className="text-3xl font-medium tracking-tight text-foreground sm:text-4xl">
            {title}
          </h1>
          {description ? (
            <p className="text-base text-muted-foreground sm:text-lg">
              {description}
            </p>
          ) : null}
        </div>
        {actions ? (
          <div className="flex shrink-0 flex-wrap gap-2">{actions}</div>
        ) : null}
      </div>
    </header>
  )
}
