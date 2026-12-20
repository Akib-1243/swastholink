"use client"

import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { QueryScope } from "@/components/common/query-scope"
import { routes } from "@/config/routes"
import { useUnreadCount } from "../hooks/use-unread-count"

function Bell() {
  const unread = useUnreadCount()
  const count = unread.data ?? 0
  const label = count > 0 ? `Notifications, ${count} unread` : "Notifications"
  return (
    <Link
      href={routes.notifications}
      aria-label={label}
      title={label}
      className={cn(
        buttonVariants({ variant: "ghost", size: "icon" }),
        "relative min-h-11 min-w-11"
      )}
    >
      <icons.bell aria-hidden="true" />
      {count > 0 ? (
        <span
          aria-hidden="true"
          className="absolute top-1.5 right-1.5 flex min-w-4 items-center justify-center rounded-full bg-destructive px-1 text-[10px] leading-4 font-semibold text-destructive-foreground tabular-nums"
        >
          {count > 99 ? "99+" : count}
        </span>
      ) : null}
    </Link>
  )
}

/** The header bell, with the unread count when there is one. */
export function NotificationBell() {
  return (
    <QueryScope>
      <Bell />
    </QueryScope>
  )
}
