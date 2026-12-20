import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseAssignmentsView } from "@/features/response"

export const metadata: Metadata = { title: "Assignments" }

export default function ResponseAssignmentsPage() {
  return (
    <>
      <PageHeader
        title={"Assignments"}
        description={"Responders assigned to requests."}
      />
      <ResponseAssignmentsView />
    </>
  )
}
