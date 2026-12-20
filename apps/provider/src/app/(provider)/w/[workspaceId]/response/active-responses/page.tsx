import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseActiveResponsesView } from "@/features/response"

export const metadata: Metadata = { title: "Active Responses" }

export default function ResponseActiveResponsesPage() {
  return (
    <>
      <PageHeader
        title={"Active Responses"}
        description={"Responses in progress right now."}
      />
      <ResponseActiveResponsesView />
    </>
  )
}
