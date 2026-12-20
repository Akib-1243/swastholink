import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CarePlanDetailView } from "@/features/care"

export const metadata: Metadata = { title: "Plans detail" }

export default function CarePlansDetailPage() {
  return (
    <>
      <PageHeader
        title={"Plans detail"}
        description={"One care plan with its facts and allowed actions."}
      />
      <CarePlanDetailView />
    </>
  )
}
