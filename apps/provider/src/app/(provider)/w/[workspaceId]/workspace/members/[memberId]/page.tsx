import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceMemberDetailView } from "@/features/workspace"

export const metadata: Metadata = { title: "Members detail" }

export default function WorkspaceMembersDetailPage() {
  return (
    <>
      <PageHeader
        title={"Members detail"}
        description={"One member with their roles and access."}
      />
      <WorkspaceMemberDetailView />
    </>
  )
}
