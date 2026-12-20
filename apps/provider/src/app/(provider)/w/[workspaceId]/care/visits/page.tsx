import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareVisitsView } from "@/features/care"

export const metadata: Metadata = { title: "Visits" }

export default function CareVisitsPage() {
  return (
    <>
      <PageHeader
        title={"Visits"}
        description={"Scheduled and completed care visits."}
      />
      <CareVisitsView />
    </>
  )
}
