import Link from "next/link"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { requireWorkspaceAccess } from "@swastholink/auth"
import { requireAuth } from "@/lib/auth/require-auth"
import { routes } from "@/config/routes"

export default async function WorkspaceOverviewPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  const session = await requireAuth(routes.workspaces)
  const { workspace } = requireWorkspaceAccess(session, workspaceId)
  return (
    <section className="space-y-5 p-6">
      <PageHeader
        title={workspace.name}
        description={
          workspace.organizationId
            ? "Organization workspace"
            : "Personal practice"
        }
      />
      <Link
        prefetch={false}
        className="text-sm font-medium underline"
        href={routes.workspaces}
      >
        Switch workspace
      </Link>
    </section>
  )
}
