import * as React from "react"
import { cn } from "../lib/utils"
import { buttonVariants } from "./button"
import { AutoBackButton, BackIconLink } from "./route-breadcrumb"

export interface PageHeaderProps {
  readonly title: string
  readonly description?: string
  readonly actions?: React.ReactNode
  readonly backHref?: string
  readonly backLabel?: string
  readonly className?: string
}

export function PageHeader({
  title,
  description,
  actions,
  backHref,
  backLabel,
  className,
}: PageHeaderProps) {
  const backButtonClassName = cn(
    buttonVariants({ variant: "ghost", size: "icon" }),
    "size-11 rounded-full"
  )

  return (
    <div
      className={cn(
        "flex flex-col gap-3 pb-5 sm:flex-row sm:items-center sm:justify-between",
        className
      )}
    >
      <div className="min-w-0 space-y-1">
        <div className="flex min-w-0 items-center gap-2">
          {backHref ? (
            <BackIconLink
              href={backHref}
              label={backLabel ?? "previous page"}
              ariaLabel={backLabel}
              className={backButtonClassName}
            />
          ) : (
            <AutoBackButton className={backButtonClassName} />
          )}
          <h1 className="text-2xl font-medium tracking-normal text-foreground">
            {title}
          </h1>
        </div>
        {description ? (
          <p className="text-sm text-muted-foreground">{description}</p>
        ) : null}
      </div>
      {actions ? (
        <div className="flex shrink-0 flex-wrap items-center gap-2">
          {actions}
        </div>
      ) : null}
    </div>
  )
}
