import * as React from "react"
import { cn } from "cn"
import { Card } from "@swastholink/ui/components/card"

const colSpanClasses = {
  1: "",
  2: "sm:col-span-2",
  3: "sm:col-span-2 lg:col-span-3",
  4: "sm:col-span-2 lg:col-span-4",
} as const

const rowSpanClasses = {
  1: "",
  2: "sm:row-span-2",
  3: "sm:row-span-3",
} as const

/**
 * Material 3 Bento dashboard grid: 4 columns on desktop, 2 on tablet, 1 on phone.
 */
function Bento({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="bento"
      className={cn(
        "sl-pop-in grid grid-cols-1 gap-3 sm:grid-cols-2 lg:auto-rows-[132px] lg:grid-cols-4",
        className
      )}
      {...props}
    />
  )
}

/**
 * Individual tile inside a `Bento` grid. Use `featured` for the single hero tile.
 */
function BentoTile({
  colSpan = 1,
  rowSpan = 1,
  featured = false,
  variant,
  className,
  ...props
}: Omit<React.ComponentProps<typeof Card>, "variant"> & {
  colSpan?: 1 | 2 | 3 | 4
  rowSpan?: 1 | 2 | 3
  featured?: boolean
  variant?: "outlined" | "elevated" | "filled" | "premium"
}) {
  const resolvedVariant = variant ?? (featured ? "premium" : "outlined")

  const variantClasses = {
    outlined: "",
    elevated: "shadow-lg shadow-foreground/10",
    filled: "bg-muted/60",
    premium:
      "bg-gradient-to-br from-primary via-primary to-primary/80 text-primary-foreground shadow-xl shadow-primary/25",
  } as const

  return (
    <Card
      data-slot="bento-tile"
      data-variant={resolvedVariant}
      className={cn(
        "rounded-3xl p-5",
        variantClasses[resolvedVariant],
        colSpanClasses[colSpan],
        rowSpanClasses[rowSpan],
        className
      )}
      {...props}
    />
  )
}

export { Bento, BentoTile }
