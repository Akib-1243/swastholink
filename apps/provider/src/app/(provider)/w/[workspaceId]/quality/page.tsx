import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QualityView } from "@/features/governance"

export const metadata: Metadata = { title: "Quality" }

export default function QualityPage() {
  return (
    <>
      <PageHeader
        title={"Quality"}
        description={"Quality records and their review."}
      />
      <QualityView />
    </>
  )
}
