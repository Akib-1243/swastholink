
import { PageHeader } from "@swastholink/ui/components/page-header"
import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"
import { WorkspaceList } from "@/features/workspace"
import { requireAuth } from "@/lib/auth/require-auth"

export default async function WorkspacesPage() {
  const session = await requireAuth(routes.workspaces)

  return (
    <section className="mx-auto max-w-3xl space-y-6 px-5 py-10">
      <PageHeader
        title="Choose a workspace"
        description="Each tab stays in the workspace you open here."
      />

      <WorkspaceList memberships={session.memberships} />

      <a
        className="text-sm font-medium underline underline-offset-4"
        href={siteConfig.accountUrl + "/memberships"}
      >
        Manage memberships
      </a>
    </section>
  )
}
