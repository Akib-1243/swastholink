"use client"

import * as React from "react"
import { cn } from "cn"
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@swastholink/ui/components/dialog"
import { SidebarMenuButton } from "@swastholink/ui/components/sidebar"
import { icons } from "@swastholink/ui/icons"

export interface AllToolsGroup {
  readonly label: string
  readonly items: readonly { readonly title: string; readonly href: string }[]
}

export type AllToolsLinkElement = React.ElementType<{
  href: string
  onClick?: () => void
  className?: string
  children: React.ReactNode
}>

/** Categorized directory dialog triggered from the sidebar footer. */
function AllToolsDialog({
  title,
  description,
  groups,
  LinkComponent = "a",
  columns = 3,
  triggerLabel = "All tools",
  dialogClassName,
}: {
  readonly title: string
  readonly description: string
  readonly groups: readonly AllToolsGroup[]
  readonly LinkComponent?: AllToolsLinkElement
  readonly columns?: 2 | 3
  readonly triggerLabel?: string
  readonly dialogClassName?: string
}) {
  const [open, setOpen] = React.useState(false)
  const GridIcon = icons.grid

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger render={<SidebarMenuButton tooltip={triggerLabel} />}>
        <GridIcon className="shrink-0" aria-hidden="true" />
        <span>{triggerLabel}</span>
      </DialogTrigger>
      <DialogContent className={cn("sm:max-w-4xl", dialogClassName)}>
        <DialogHeader>
          <DialogTitle>{title}</DialogTitle>
          <DialogDescription>{description}</DialogDescription>
        </DialogHeader>
        <div
          className={cn(
            "grid gap-6 sm:grid-cols-2",
            columns === 3 && "lg:grid-cols-3"
          )}
        >
          {groups.map((group) => (
            <div key={group.label} className="space-y-2">
              <h3 className="text-sm font-semibold text-foreground">
                {group.label}
              </h3>
              <ul className="space-y-1">
                {group.items.map((item) => (
                  <li key={item.href}>
                    <LinkComponent
                      href={item.href}
                      onClick={() => setOpen(false)}
                      className="ui-feedback block rounded-xl px-3 py-1.5 text-sm text-muted-foreground hover:bg-primary/10 hover:text-primary"
                    >
                      {item.title}
                    </LinkComponent>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>
      </DialogContent>
    </Dialog>
  )
}

export { AllToolsDialog }
