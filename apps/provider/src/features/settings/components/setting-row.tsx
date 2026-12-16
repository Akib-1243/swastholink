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
    <div className="flex items-center justify-between gap-4 border-b py-4 last:border-0">
      <div className="min-w-0">
        <p className="font-medium">{title}</p>
        <p className="text-muted-foreground">{description}</p>
      </div>
      <div className="shrink-0">{children}</div>
    </div>
  )
}
