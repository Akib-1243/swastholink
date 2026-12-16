import Link from "next/link"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { requireWorkspaceAccess } from "@swastholink/auth"
import { requireAuth } from "@/lib/auth/require-auth"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Workspace" }

export default async function WorkspaceOverviewPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const session = await requireAuth(routes.workspaces)
  const { workspace } = requireWorkspaceAccess(session, workspaceId)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title={workspace.name}
        description={
          workspace.organizationId
            ? "Organization workspace"
            : "Personal practice"
        }
        actions={
          <Link
            prefetch={false}
            className={buttonVariants({ variant: "outline" })}
            href={routes.workspaces}
          >
            Switch workspace
          </Link>
        }
      />
    </Container>
  )
}
