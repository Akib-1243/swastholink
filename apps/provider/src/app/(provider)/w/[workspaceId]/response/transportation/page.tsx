import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseTransportationView } from "@/features/response"

export const metadata: Metadata = { title: "Transportation" }

export default function ResponseTransportationPage() {
  return (
    <>
      <PageHeader
        title={"Transportation"}
        description={"Patient transport jobs."}
      />
      <ResponseTransportationView />
    </>
  )
}
