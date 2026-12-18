"use client"

import { Button } from "@swastholink/ui/components/button"
import {
  Sheet,
  SheetContent,
  SheetDescription,
  SheetHeader,
  SheetTitle,
  SheetTrigger,
} from "@swastholink/ui/components/sheet"
import { SlidersHorizontalIcon } from "lucide-react"
import type { ReactNode } from "react"

/** The filter panel in a panel from the bottom, for phones and tablets. */
export function DirectoryFilterSheet({
  label,
  active,
  children,
}: {
  readonly label: string
  /** Number of filters in use, shown on the button. */
  readonly active: number
  readonly children: ReactNode
}) {
  return (
    <Sheet>
      <SheetTrigger render={<Button variant="outline" className="lg:hidden" />}>
        <SlidersHorizontalIcon aria-hidden="true" />
        Filters
        {active > 0 ? (
          <span className="ml-1 rounded-full bg-primary px-1.5 text-xs text-primary-foreground">
            {active}
            <span className="sr-only"> in use</span>
          </span>
        ) : null}
      </SheetTrigger>
      <SheetContent side="bottom" className="max-h-[85dvh] rounded-t-2xl p-0">
        <SheetHeader className="border-b px-4 py-3">
          <SheetTitle>Filter {label}</SheetTitle>
          <SheetDescription>Choose filters, then apply them.</SheetDescription>
        </SheetHeader>
        <div className="px-4 pb-6">{children}</div>
      </SheetContent>
    </Sheet>
  )
}
