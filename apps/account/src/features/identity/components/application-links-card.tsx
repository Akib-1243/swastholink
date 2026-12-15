import type { AccountSessionResponse } from "@swastholink/contracts"
import { ButtonLink } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { siteConfig } from "@/config/site"

/** Links only to apps the server says this account can enter. Each app checks access again. */
export function ApplicationLinksCard({
  session,
}: {
  readonly session: AccountSessionResponse
}) {
  const hasPatient = session.participations.some((p) => p.kind === "patient")
  const workspace = session.memberships.find((m) => m.status === "active")
  const hasAdmin = session.capabilities.some(
    (c) => c.scope === "platform" && c.code === "admin.enter"
  )

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Eligible Applications</CardTitle>
        <CardDescription>
          Destinations enabled by your live server-derived participations.
        </CardDescription>
      </CardHeader>
      <CardContent className="flex flex-wrap gap-2">
        {hasPatient ? (
          <ButtonLink href={`${siteConfig.portalUrl}/dashboard`} size="sm">
            Patient Portal
          </ButtonLink>
        ) : null}
        {workspace ? (
          <ButtonLink
            href={`${siteConfig.providerUrl}/w/${workspace.workspaceId}`}
            size="sm"
            variant="outline"
          >
            Provider Workspace
          </ButtonLink>
        ) : null}
        {hasAdmin ? (
          <ButtonLink
            href={`${siteConfig.adminUrl}/dashboard`}
            size="sm"
            variant="outline"
          >
            Admin Console
          </ButtonLink>
        ) : null}
        {!hasPatient && !workspace && !hasAdmin ? (
          <p className="text-sm text-muted-foreground">
            No application workspaces enrolled yet. Add a participation to get
            started.
          </p>
        ) : null}
      </CardContent>
    </Card>
  )
}
