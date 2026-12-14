import * as React from "react"
import { AlertCircle, CheckCircle2, Info, TriangleAlert } from "lucide-react"
import { cn } from "../lib/utils"

export type StatusBannerTone = "info" | "success" | "warning" | "error"

export interface StatusBannerProps {
  readonly tone?: StatusBannerTone
  readonly title: string
  readonly description?: string
  readonly action?: React.ReactNode
  readonly className?: string
}

const toneStyles: Record<StatusBannerTone, string> = {
  info: "border-border bg-muted/50 text-foreground",
  success:
    "border-emerald-500/30 bg-emerald-500/10 text-emerald-950 dark:text-emerald-100",
  warning:
    "border-amber-500/30 bg-amber-500/10 text-amber-950 dark:text-amber-100",
  error: "border-destructive/30 bg-destructive/10 text-destructive",
}

export function StatusBanner({
  tone = "info",
  title,
  description,
  action,
  className,
}: StatusBannerProps) {
  const Icon =
    tone === "success"
      ? CheckCircle2
      : tone === "warning"
        ? TriangleAlert
        : tone === "error"
          ? AlertCircle
          : Info

  return (
    <div
      role={tone === "error" ? "alert" : "status"}
      className={cn(
        "flex flex-col gap-3 rounded-xl border px-4 py-3 sm:flex-row sm:items-center sm:justify-between",
        toneStyles[tone],
        className
      )}
    >
      <div className="flex items-start gap-3">
        <Icon className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
        <div className="min-w-0 space-y-0.5">
          <p className="text-sm font-medium">{title}</p>
          {description ? (
            <p className="text-xs opacity-90">{description}</p>
          ) : null}
        </div>
      </div>
      {action ? <div className="shrink-0">{action}</div> : null}
    </div>
  )
}
