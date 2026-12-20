import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceDepartmentDetailView } from "@/features/workspace"

export const metadata: Metadata = { title: "Departments detail" }

export default function WorkspaceDepartmentsDetailPage() {
  return (
    <>
      <PageHeader
        title={"Departments detail"}
        description={"One department with its facts."}
      />
      <WorkspaceDepartmentDetailView />
    </>
  )
}
