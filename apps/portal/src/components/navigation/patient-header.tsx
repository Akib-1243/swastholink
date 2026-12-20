"use client"

import { AppBar, AppSearch } from "@swastholink/ui/components/app-bar"
import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { buttonVariants } from "@swastholink/ui/components/button"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
import { navigation, type PortalUser } from "@/config/navigation"
import { siteConfig } from "@/config/site"
import { routes } from "@/lib/routes"
import { NotificationBell } from "@/features/notifications"

const searchGroups = [
  { label: "Care", items: navigation.main },
  { label: "Account", items: navigation.account },
]

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean)
  const first = parts[0] ?? ""
  const second = parts[1] ?? ""
  if (first && second) {
    return `${first.charAt(0)}${second.charAt(0)}`.toUpperCase()
  }
  return first.slice(0, 2).toUpperCase() || "SL"
}

/**
 * The 64px app bar shared by every portal page: navigation trigger, brand,
 * the destination search, and the patient's own actions on the right.
 */
export function PatientHeader({ user }: { user?: PortalUser }) {
  const router = useRouter()
  const HelpIcon = icons.help
  const ProfileIcon = icons.user

  return (
    <AppBar
      className="border-b-0"
      leading={
        <>
          <SidebarTrigger className="size-11" />
          <Link
            href={routes.dashboard}
            className="flex min-w-0 items-center rounded-full px-2 py-1 outline-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-solid"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Patient Portal"
              markClassName="size-8"
              textClassName="max-md:[&>span:nth-child(2)]:hidden max-sm:hidden"
            />
          </Link>
        </>
      }
      search={
        <AppSearch
          groups={searchGroups}
          onNavigate={(href) => router.push(href)}
          placeholder="Search the portal"
          storageKey="sl-recent-portal"
          className="max-sm:size-11"
        />
      }
      trailing={
        <>
          <Link
            href={routes.appointments.book}
            className={cn(
              buttonVariants({ size: "sm" }),
              "mr-1 hidden h-9 px-3.5 lg:inline-flex"
            )}
          >
            <icons.plus aria-hidden="true" />
            Book appointment
          </Link>
          <NotificationBell />
          <ThemeToggle />
          <Link
            href={routes.support.index}
            aria-label="Help and support"
            title="Help and support"
            className={cn(
              buttonVariants({ variant: "ghost", size: "icon" }),
              "min-h-11 min-w-11"
            )}
          >
            <HelpIcon aria-hidden="true" />
          </Link>
          <span
            className="mx-1 hidden h-6 w-px bg-border/60 sm:block"
            aria-hidden="true"
          />
          <Link
            href={routes.settings.profile}
            aria-label="Patient profile"
            title="Profile"
            className={cn(
              buttonVariants({ variant: "ghost", size: "sm" }),
              "ml-0.5 h-11 min-w-11 gap-2 rounded-full px-1.5 sm:pr-3"
            )}
          >
            {user ? (
              <Avatar size="sm">
                <AvatarFallback>{getInitials(user.name)}</AvatarFallback>
              </Avatar>
            ) : (
              <ProfileIcon className="size-5" aria-hidden="true" />
            )}
            <span className="hidden max-w-28 truncate text-sm font-medium sm:inline">
              {user ? (user.name.split(/\s+/)[0] ?? "Profile") : "Profile"}
            </span>
          </Link>
        </>
      }
    />
  )
}
