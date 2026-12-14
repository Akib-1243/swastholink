import Link from "next/link"
import {
  Card,
  CardHeader,
  CardTitle,
  CardDescription,
} from "@swastholink/ui/components/card"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { requireAuth } from "@/lib/auth/require-auth"
import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"

export default async function WorkspacesPage() {
  const session = await requireAuth(routes.workspaces)
  const choices = session.memberships.filter(
    (m) => m.status === "active" && m.capabilities.includes("workspace.read")
  )
  return (
    <section className="mx-auto max-w-3xl space-y-6 px-5 py-10">
      <PageHeader
        title="Choose a workspace"
        description="Each tab stays in the workspace you open here."
      />
      {choices.length === 0 && (
        <p className="text-sm text-muted-foreground">
          Your account has no eligible workspaces.
        </p>
      )}
      <ul className="grid gap-3">
        {choices.map(({ workspace, capabilities }) => (
          <li key={workspace.workspaceId}>
            <Card>
              <CardHeader>
                <CardTitle>{workspace.name}</CardTitle>
                <CardDescription>
                  {workspace.organizationId
                    ? "Organization"
                    : "Personal practice"}
                </CardDescription>
                {capabilities.includes("provider.enter") ? (
                  <Link
                    prefetch={false}
                    className="text-sm font-medium underline underline-offset-4"
                    href={routes.workspace(workspace.workspaceId)}
                  >
                    Open workspace
                  </Link>
                ) : (
                  <p className="text-sm text-muted-foreground">
                    Professional verification is required to enter.
                  </p>
                )}
              </CardHeader>
            </Card>
          </li>
        ))}
      </ul>
      <a
        className="text-sm font-medium underline underline-offset-4"
        href={siteConfig.accountUrl + "/memberships"}
      >
        Manage memberships
      </a>
    </section>
  )
}
