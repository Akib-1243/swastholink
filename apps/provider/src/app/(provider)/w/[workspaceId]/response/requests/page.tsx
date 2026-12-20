import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseRequestsView } from "@/features/response"

export const metadata: Metadata = { title: "Requests" }

export default function ResponseRequestsPage() {
  return (
    <>
      <PageHeader
        title={"Requests"}
        description={"Incoming requests for response."}
      />
      <ResponseRequestsView />
    </>
  )
}
