import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceDepartmentsView } from "@/features/workspace"

export const metadata: Metadata = { title: "Departments" }

export default function WorkspaceDepartmentsPage() {
  return (
    <>
      <PageHeader
        title={"Departments"}
        description={"Departments in this workspace."}
      />
      <WorkspaceDepartmentsView />
    </>
  )
}
