import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"
import { WorkspaceList } from "@/features/workspace"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Workspaces" }

export default async function WorkspacesPage() {
  const session = await requireAuth(routes.workspaces)

  return (
    <Container size="xl" className="space-y-6 py-10">
      <PageHeader
        title="Choose a workspace"
        description="Each tab stays in the workspace you open here."
      />

      <WorkspaceList memberships={session.memberships} />

      <a
        className={buttonVariants({ variant: "outline" })}
        href={siteConfig.accountUrl + "/memberships"}
      >
        Manage memberships
      </a>
    </Container>
  )
}
