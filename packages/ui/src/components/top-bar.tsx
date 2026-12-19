import * as React from "react"
import { cn } from "cn"
import {
  AppBar as TopBar,
  AppSearch,
  type AppSearchGroup,
  type AppSearchItem,
} from "@swastholink/ui/components/app-bar"

/**
 * Brand lockup for `TopBar`: gradient squircle mark, semibold wordmark and an optional muted app name.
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
        "inline-flex items-center gap-2 text-base font-semibold tracking-tight whitespace-nowrap text-foreground",
        className
      )}
    >
      {mark ? (
        <span className="inline-flex size-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-primary/80 text-primary-foreground shadow-md shadow-primary/30 [&_svg]:size-5">
          {mark}
        </span>
      ) : null}
      <span>SwasthoLink</span>
      {appName ? (
        <span className="font-normal text-muted-foreground">{appName}</span>
      ) : null}
    </span>
  )
}

export { TopBar, TopBarBrand, AppSearch }
export type { AppSearchGroup, AppSearchItem }
