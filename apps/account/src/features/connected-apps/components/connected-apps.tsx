"use client"

import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { siteConfig } from "@/config/site"
import { routes } from "@/lib/routes"
import { useConnectedApps } from "../hooks/use-connected-apps"

const OpenIcon = icons["arrow-up-right"]

interface App {
  readonly key: string
  readonly name: string
  readonly description: string
  readonly icon: IconName
  readonly href: string | null
  readonly detail?: string
}

/**
 * The SwasthoLink apps this account can open, from what the server says the
 * account is allowed. Each app checks access again when opened.
 */
export function ConnectedApps() {
  const session = useConnectedApps()
  if (session.isPending) return <Skeleton className="h-64 w-full" />
  if (session.isError) {
    return (
      <ErrorState
        title="Your apps could not be loaded"
        description="Try again in a moment."
        onRetry={() => void session.refetch()}
      />
    )
  }
  const { participations, memberships, capabilities } = session.data
  const hasPatient = participations.some((p) => p.kind === "patient")
  const active = memberships.filter((m) => m.status === "active")
  const hasAdmin = capabilities.some(
    (c) => c.scope === "platform" && c.code === "admin.enter"
  )

  const apps: App[] = [
    {
      key: "portal",
      name: "Patient Portal",
      description: "Your appointments, records, medicines and bills.",
      icon: "heart",
      href: hasPatient ? `${siteConfig.portalUrl}/dashboard` : null,
    },
    ...(active.length > 0
      ? active.map((membership) => ({
          key: `provider-${membership.id}`,
          name: membership.workspaceName,
          description: "Provider workspace for your clinical work.",
          icon: "building" as const,
          href: `${siteConfig.providerUrl}/w/${membership.workspaceId}`,
          detail:
            membership.roles.length > 0
              ? membership.roles.join(", ")
              : undefined,
        }))
      : [
          {
            key: "provider",
            name: "Provider Workspace",
            description: "For doctors, staff and organizations who give care.",
            icon: "building" as const,
            href: null,
          },
        ]),
    ...(hasAdmin
      ? [
          {
            key: "admin",
            name: "Admin Console",
            description: "Platform administration.",
            icon: "shield" as const,
            href: `${siteConfig.adminUrl}/dashboard`,
          },
        ]
      : []),
  ]

  return (
    <div className="space-y-6">
      <ul className="grid gap-3 md:grid-cols-2">
        {apps.map((app) => {
          const Icon = icons[app.icon]
          return (
            <li key={app.key}>
              <Card className="h-full">
                <CardContent className="flex h-full flex-col gap-4">
                  <div className="flex items-start gap-3">
                    <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                      <Icon className="size-5" aria-hidden="true" />
                    </span>
                    <div className="min-w-0 flex-1">
                      <p className="truncate font-medium">{app.name}</p>
                      <p className="text-sm text-muted-foreground">
                        {app.description}
                      </p>
                      {app.detail ? (
                        <p className="mt-1 text-xs text-muted-foreground capitalize">
                          {app.detail}
                        </p>
                      ) : null}
                    </div>
                    <Badge variant={app.href ? "success" : "secondary"}>
                      {app.href ? "Connected" : "Not set up"}
                    </Badge>
                  </div>
                  <div className="mt-auto">
                    {app.href ? (
                      <a
                        href={app.href}
                        className={buttonVariants({ size: "sm" })}
                      >
                        Open
                        <OpenIcon aria-hidden="true" />
                      </a>
                    ) : (
                      <Link
                        href={routes.onboarding.accountType}
                        className={cn(
                          buttonVariants({ size: "sm", variant: "outline" })
                        )}
                      >
                        Set up
                      </Link>
                    )}
                  </div>
                </CardContent>
              </Card>
            </li>
          )
        })}
      </ul>
      <p className="text-sm text-muted-foreground">
        Apps made by other companies cannot connect to your SwasthoLink account
        yet.
      </p>
    </div>
  )
}
