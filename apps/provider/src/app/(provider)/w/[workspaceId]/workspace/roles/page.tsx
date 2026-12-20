import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceRolesView } from "@/features/workspace"

export const metadata: Metadata = { title: "Roles" }

export default function WorkspaceRolesPage() {
  return (
    <>
      <PageHeader
        title={"Roles"}
        description={"Roles that can be granted in this workspace."}
      />
      <WorkspaceRolesView />
    </>
  )
}
