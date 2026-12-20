import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceResourcesView } from "@/features/workspace"

export const metadata: Metadata = { title: "Resources" }

export default function WorkspaceResourcesPage() {
  return (
    <>
      <PageHeader
        title={"Resources"}
        description={"Equipment and resources of this workspace."}
      />
      <WorkspaceResourcesView />
    </>
  )
}
