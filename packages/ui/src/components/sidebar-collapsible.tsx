"use client"

import * as React from "react"
import { cn } from "cn"
import { ChevronRightIcon } from "lucide-react"
import {
  Collapsible,
  CollapsibleContent,
  CollapsibleTrigger,
} from "@swastholink/ui/components/collapsible"
import {
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarMenuSub,
  useSidebar,
} from "@swastholink/ui/components/sidebar"

/**
 * Collapsible parent item for `SidebarMenu` that auto-expands when a child
 * route is active and expands the icon rail when clicked while collapsed.
 */
function SidebarCollapsibleItem({
  label,
  icon,
  active = false,
  hasActiveChild = false,
  children,
}: {
  label: string
  icon: React.ReactNode
  active?: boolean
  hasActiveChild?: boolean
  children: React.ReactNode
}) {
  const { state, isMobile, setOpen } = useSidebar()
  const [userOpen, setUserOpen] = React.useState<boolean | null>(null)
  const isOpen = userOpen ?? hasActiveChild

  const handleOpenChange = (nextOpen: boolean) => {
    if (state === "collapsed" && !isMobile) {
      setOpen(true)
      setUserOpen(true)
      return
    }
    setUserOpen(nextOpen)
  }

  return (
    <SidebarMenuItem>
      <Collapsible open={isOpen} onOpenChange={handleOpenChange}>
        <CollapsibleTrigger
          render={
            <SidebarMenuButton
              isActive={active || (!isOpen && hasActiveChild)}
              tooltip={label}
            />
          }
        >
          {icon}
          <span className="min-w-0 flex-1 truncate">{label}</span>
          <ChevronRightIcon
            aria-hidden="true"
            className={cn(
              "ml-auto size-4 shrink-0 transition-transform duration-(--dur-short) ease-(--ease-standard) group-data-[collapsible=icon]:hidden",
              isOpen && "rotate-90"
            )}
          />
        </CollapsibleTrigger>
        <CollapsibleContent>
          <SidebarMenuSub>{children}</SidebarMenuSub>
        </CollapsibleContent>
      </Collapsible>
    </SidebarMenuItem>
  )
}

export { SidebarCollapsibleItem }
