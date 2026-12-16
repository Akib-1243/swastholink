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
  success: "border-success/30 bg-success/10 text-foreground",
  warning: "border-warning/30 bg-warning/10 text-foreground",
  error: "border-destructive/30 bg-destructive/10 text-destructive",
}

const iconStyles: Record<StatusBannerTone, string> = {
  info: "text-muted-foreground",
  success: "text-success",
  warning: "text-warning",
  error: "text-destructive",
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
        <Icon
          className={cn("mt-0.5 size-4 shrink-0", iconStyles[tone])}
          aria-hidden="true"
        />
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
