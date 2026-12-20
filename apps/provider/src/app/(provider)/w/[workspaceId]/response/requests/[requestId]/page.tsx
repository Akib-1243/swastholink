import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseRequestDetailView } from "@/features/response"

export const metadata: Metadata = { title: "Requests detail" }

export default function ResponseRequestsDetailPage() {
  return (
    <>
      <PageHeader
        title={"Requests detail"}
        description={"One response request with its facts and actions."}
      />
      <ResponseRequestDetailView />
    </>
  )
}
