import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ClinicalSummary } from "@/features/intelligence"

export const metadata: Metadata = { title: "Clinical summary" }

export default function ClinicalSummaryPage() {
  return (
    <>
      <PageHeader
        title="Clinical summary"
        description="One view of the documented clinical information."
      />
      <ClinicalSummary />
    </>
  )
}
