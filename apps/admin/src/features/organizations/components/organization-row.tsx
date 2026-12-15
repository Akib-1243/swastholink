import type { OrganizationDirectoryItem } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import Link from "next/link"
import { routes } from "@/config/routes"

export function OrganizationRow({
  organization,
}: {
  readonly organization: OrganizationDirectoryItem
}) {
  return (
    <li className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
      <div>
        <Link
          className="font-semibold underline-offset-4 hover:underline"
          href={routes.organizations.detail(organization.id)}
        >
          {organization.name}
        </Link>
        <p className="break-all text-muted-foreground">
          {organization.slug} · Workspaces: {organization.workspaceCount}
        </p>
      </div>
      <Badge
        variant={organization.status === "active" ? "secondary" : "destructive"}
        className="capitalize"
      >
        {organization.status}
      </Badge>
    </li>
  )
}
