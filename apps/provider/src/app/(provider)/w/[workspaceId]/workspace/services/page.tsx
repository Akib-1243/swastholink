import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceServicesView } from "@/features/workspace"

export const metadata: Metadata = { title: "Services" }

export default function WorkspaceServicesPage() {
  return (
    <>
      <PageHeader
        title={"Services"}
        description={"Services offered by this workspace."}
      />
      <WorkspaceServicesView />
    </>
  )
}
