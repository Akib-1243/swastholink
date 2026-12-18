import * as React from "react"
import { cn } from "cn"
import {
  AppBar as TopBar,
  AppSearch,
  type AppSearchGroup,
  type AppSearchItem,
} from "@swastholink/ui/components/app-bar"

/**
 * Brand lockup for `TopBar`: square mark slot, "SwasthoLink" in `title-lg`, and optional muted app name.
 */
function TopBarBrand({
  mark,
  appName,
  className,
}: {
  mark?: React.ReactNode
  appName?: string
  className?: string
}) {
  return (
    <span
      data-slot="top-bar-brand"
      className={cn(
        "title-lg inline-flex items-center gap-2 whitespace-nowrap text-ink",
        className
      )}
    >
      {mark ? (
        <span className="inline-flex size-7 shrink-0 items-center justify-center rounded-sm bg-primary text-on-primary [&_svg]:size-5">
          {mark}
        </span>
      ) : null}
      <span>SwasthoLink</span>
      {appName ? <span className="text-ink-muted">{appName}</span> : null}
    </span>
  )
}

export { TopBar, TopBarBrand, AppSearch }
export type { AppSearchGroup, AppSearchItem }
