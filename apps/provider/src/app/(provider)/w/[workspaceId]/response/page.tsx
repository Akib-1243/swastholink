import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseHubView } from "@/features/response"

export const metadata: Metadata = { title: "Response" }

export default function ResponsePage() {
  return (
    <>
      <PageHeader
        title={"Response"}
        description={"Requests, dispatch, responders and transport."}
      />
      <ResponseHubView />
    </>
  )
}
