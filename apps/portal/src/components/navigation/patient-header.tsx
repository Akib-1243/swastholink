"use client"

import { AppBar, AppSearch } from "@swastholink/ui/components/app-bar"
import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { buttonVariants } from "@swastholink/ui/components/button"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { useRouter } from "next/navigation"
import { cn } from "@swastholink/ui/lib/utils"
import { navigation, type PortalUser } from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"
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

export function PatientHeader({ user }: { user?: PortalUser }) {
  const router = useRouter()
  const HelpIcon = icons.help
  const ProfileIcon = icons.user

  return (
    <AppBar
      className="border-border/70 bg-background/85 shadow-sm backdrop-blur-xl supports-[backdrop-filter]:bg-background/75"
      leading={
        <>
          <SidebarTrigger className="size-11" />
          <Link
            href={routes.dashboard}
            className="flex min-w-0 items-center rounded-full px-2 outline-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-solid"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Patient Portal"
              markClassName="size-7"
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
            className={cn(buttonVariants({ size: "sm" }), "mr-1 hidden min-h-9 lg:inline-flex")}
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
          <Link
            href={routes.settings.profile}
            aria-label="Patient profile"
            title="Profile"
            className={cn(
              buttonVariants({ variant: "ghost", size: "sm" }),
              "ml-1 min-h-11 min-w-11 gap-2 px-2"
            )}
          >
            {user ? (
              <Avatar size="sm">
                <AvatarFallback>{getInitials(user.name)}</AvatarFallback>
              </Avatar>
            ) : (
              <ProfileIcon className="size-5" aria-hidden="true" />
            )}
            <span className="sr-only sm:not-sr-only">Profile</span>
          </Link>
        </>
      }
    />
  )
}
