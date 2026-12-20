import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareTasksView } from "@/features/care"

export const metadata: Metadata = { title: "Tasks" }

export default function CareTasksPage() {
  return (
    <>
      <PageHeader
        title={"Tasks"}
        description={"Care tasks assigned to the team."}
      />
      <CareTasksView />
    </>
  )
}
