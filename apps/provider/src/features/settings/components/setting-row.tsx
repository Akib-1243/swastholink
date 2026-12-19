import type { ReactNode } from "react"

/** One setting, with its control on the right. */
export function SettingRow({
  title,
  description,
  children,
}: {
  readonly title: string
  readonly description: string
  readonly children: ReactNode
}) {
  return (
    <div className="flex items-center justify-between gap-4 rounded-2xl px-4 py-3.5 transition-colors hover:bg-muted/40">
      <div className="min-w-0">
        <p className="font-medium">{title}</p>
        <p className="text-muted-foreground">{description}</p>
      </div>
      <div className="shrink-0">{children}</div>
    </div>
  )
}
