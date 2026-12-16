import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import { DocumentList } from "@/features/documents"

export const metadata: Metadata = { title: "Documents" }

export default function DocumentsPage() {
  return (
    <WorkspaceSection label="Documents">
      <PageHeader
        title="Documents"
        description="Files that belong to this workspace."
        actions={<Button disabled>Add document</Button>}
      />
      <DocumentList />
    </WorkspaceSection>
  )
}
