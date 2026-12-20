import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseFleetView } from "@/features/response"

export const metadata: Metadata = { title: "Fleet" }

export default function ResponseFleetPage() {
  return (
    <>
      <PageHeader
        title={"Fleet"}
        description={"Ambulances and their readiness."}
      />
      <ResponseFleetView />
    </>
  )
}
