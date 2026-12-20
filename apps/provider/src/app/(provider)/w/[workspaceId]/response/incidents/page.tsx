import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseIncidentsView } from "@/features/response"

export const metadata: Metadata = { title: "Incidents" }

export default function ResponseIncidentsPage() {
  return (
    <>
      <PageHeader
        title={"Incidents"}
        description={"Response incidents under review."}
      />
      <ResponseIncidentsView />
    </>
  )
}
