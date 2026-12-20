import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SafetyView } from "@/features/governance"

export const metadata: Metadata = { title: "Safety" }

export default function SafetyPage() {
  return (
    <>
      <PageHeader
        title={"Safety"}
        description={"Clinical safety events and their review."}
      />
      <SafetyView />
    </>
  )
}
